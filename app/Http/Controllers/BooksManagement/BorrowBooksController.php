<?php

namespace App\Http\Controllers\BooksManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BorrowBook;
use App\Models\BooksList;
use App\Models\RegisteredUsers;
use Carbon\Carbon;
use App\Mail\BorrowApprovedMail;
use App\Mail\BorrowRejectedMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Notifications\NotificationController;


class BorrowBooksController extends Controller
{
    public function index()
    {   
        return view('BooksManagement.ManageBorrowBooksView');
    }

    public function getBorrowedBooks(Request $request)
    {
        $query = BorrowBook::with('book', 'user')->where('status', 'Pending');

        $totalData = BorrowBook::count();

        // Search filter
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($q2) use ($search) {
                    $q2->where('book_title', 'like', "%{$search}%")
                    ->orWhere('book_isbn', 'like', "%{$search}%");
                })->orWhereHas('user', function ($q3) use ($search) {
                    $q3->where('fullname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        $totalFiltered = $query->count();

        // Ordering
        if ($request->has('order')) {
            $orderColIndex = $request->input('order.0.column');
            $orderDir = $request->input('order.0.dir');
            $columns = ['id', 'book_title', 'user_name', 'role', 'status', 'created_at', 'approved_at', 'due_date'];
            if (isset($columns[$orderColIndex])) {
                $query->orderBy($columns[$orderColIndex], $orderDir);
            }
        }

        // Pagination
        $borrowedBooks = $query->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get();

        $data = [];
        foreach ($borrowedBooks as $borrow) {
            // Role badge inline HTML
            $roleHtml = '<span class="badge '.
                ($borrow->user->role === 'Student' ? 'bg-primary' :
                ($borrow->user->role === 'Faculty' ? 'bg-success' : 'bg-secondary')).'">'.
                ($borrow->user->role ?? 'User').'</span>';

            // Dropdown actions inline HTML - includes Approve and Reject
            $actionHtml = '
                <div class="dropdown">
                    <button class="btn btn-sm btn-icon btn-text-secondary dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <form action="'.route('borrow-books.approve', $borrow->id).'" method="POST" class="approve-form">
                            '.csrf_field().method_field('PUT').'
                            <button type="submit" class="dropdown-item text-success">
                                <i class="ti ti-check me-1"></i> Approve
                            </button>
                        </form>
                        <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="rejectBorrow('.$borrow->id.', \''.addslashes($borrow->book->book_title ?? 'this book').'\')">
                            <i class="ti ti-x me-1"></i> Reject
                        </a>
                    </div>
                </div>
            ';

            $data[] = [
                'id'          => $borrow->id,
                'book_title'  => $borrow->book->book_title ?? 'N/A',
                'user_name'   => $borrow->user->fullname ?? 'N/A',
                'role'        => $roleHtml,
                'status'      => match ($borrow->status) {
                    'Approved' => '<span class="badge bg-success">Approved</span>',
                    'Pending'  => '<span class="badge bg-warning">Pending</span>',
                    default    => '<span class="badge bg-secondary">'.$borrow->status.'</span>',
                },
                'created_at'  => $borrow->created_at  ? '<pre>' . Carbon::parse($borrow->created_at)->timezone('Asia/Manila')->format('M d, Y h:i A') . '</pre>' : null,
                'action'      => $actionHtml,
            ];
        }

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data'            => $data,
        ]);
    }

    public function approve(Request $request, $id)
    {
        $borrow = BorrowBook::with('book', 'user')->findOrFail($id);

        // Check if the book is already borrowed
        $existingBorrow = BorrowBook::where('book_id', $borrow->book_id)
            ->where('status', 'Approved')
            ->whereNull('return_due_at')
            ->first();

        if ($existingBorrow) {
            //email rejection to current user
            Mail::to($borrow->user->email)->send(
                new BorrowRejectedMail($borrow, $existingBorrow->due_date)
            );

            // Delete rejected request
            $borrow->delete();

            return redirect()->back()->with('error', 'This book is already borrowed by another user!');
        }

        // Approve current borrow
        $borrow->status = 'Approved';
        $borrow->approved_at = now();

        // Use admin-provided return date if available, otherwise use default
        if ($request->has('return_date') && $request->return_date) {
            $borrow->due_date = Carbon::parse($request->return_date);
        } else {
            // Fallback to default dates
            if ($borrow->user->role === 'Student') {
                $borrow->due_date = Carbon::now()->addWeek();
            } elseif ($borrow->user->role === 'Faculty') {
                $borrow->due_date = Carbon::now()->addMonth();
            }
        }

        $borrow->save();

        // Send approval email
        Mail::to($borrow->user->email)->send(new BorrowApprovedMail($borrow));

        // Send notification to user
        NotificationController::createNotification(
            $borrow->user_id,
            'borrow',
            'Borrow Request Approved',
            'Your request to borrow "' . $borrow->book->book_title . '" has been approved. Due date: ' . $borrow->due_date->format('M d, Y'),
            $borrow->id,
            'borrow_book'
        );

        // Send notification to admins
        $admins = RegisteredUsers::whereHas('roles', function($q) {
            $q->where('name', 'super-admin');
        })->get();

        foreach ($admins as $admin) {
            NotificationController::createNotification(
                $admin->id,
                'borrow',
                'Book Borrowed',
                $borrow->user->fullname . ' borrowed "' . $borrow->book->book_title . '"',
                $borrow->id,
                'borrow_book'
            );
        }

        //update the book status and decrease copies_available
        $book = $borrow->book;
        
        // Decrease available copies
        if ($book->copies_available > 0) {
            $book->copies_available = $book->copies_available - 1;
        }
        
        // If no more copies available, mark as Borrowed
        if ($book->copies_available == 0) {
            $book->book_status = 'Borrowed';
        }
        
        $book->save();

        // Reject & delete ALL other pending requests for the same book
        $otherRequests = BorrowBook::with('user')
            ->where('book_id', $borrow->book_id)
            ->where('id', '!=', $borrow->id)
            ->where('status', 'Pending')
            ->get();

        foreach ($otherRequests as $request) {
            // Send rejection email before delete
            Mail::to($request->user->email)->send(
                new BorrowRejectedMail($request, $borrow->due_date)
            );

            // Delete record
            $request->delete();
        }

        return redirect()->back()->with('success', 'Borrow request approved successfully!');
    }

    public function ApprovedBorrowIndex()
    {
        return view('BooksManagement.ApprovedBorrowedBooksView');
    }

    public function getApprovedBorrowedBooks(Request $request)
    {
        $query = BorrowBook::with('book', 'user')->where('status', 'Approved');

        $totalData = BorrowBook::count();

        // Search filter
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($q2) use ($search) {
                    $q2->where('book_title', 'like', "%{$search}%")
                    ->orWhere('book_isbn', 'like', "%{$search}%");
                })->orWhereHas('user', function ($q3) use ($search) {
                    $q3->where('fullname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        $totalFiltered = $query->count();

        // Ordering
        if ($request->has('order')) {
            $orderColIndex = $request->input('order.0.column');
            $orderDir = $request->input('order.0.dir');
            $columns = ['id', 'book_title', 'user_name', 'role', 'status', 'created_at', 'approved_at', 'due_date'];
            if (isset($columns[$orderColIndex])) {
                $query->orderBy($columns[$orderColIndex], $orderDir);
            }
        }

        // Pagination
        $borrowedBooks = $query->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get();

        $data = [];
        foreach ($borrowedBooks as $borrow) {
            // Role badge inline HTML
            if ($borrow->user) {
                $roleHtml = '<span class="badge '.
                    ($borrow->user->role === 'Student' ? 'bg-primary' :
                    ($borrow->user->role === 'Faculty' ? 'bg-success' : 'bg-secondary')).'">'.
                    $borrow->user->role.'</span>';
            } else {
                $roleHtml = '<span class="badge bg-secondary">N/A</span>';
            }


            // Dropdown actions inline HTML - Admin can mark as returned anytime
            $actionHtml = '
                <div class="dropdown">
                    <button class="btn btn-sm btn-icon btn-text-secondary dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <form action="'.route('borrow-books.delete-approved', $borrow->id).'" method="POST" class="approve-form">
                            '.csrf_field().method_field('DELETE').'
                            <button type="submit" class="dropdown-item text-success">
                                <i class="ti ti-check me-1"></i> Mark as Returned
                            </button>
                        </form>
                    </div>
                </div>
            ';

            $daysRemaining = null;

            if ($borrow->due_date) {
                $due = Carbon::parse($borrow->due_date)->timezone('Asia/Manila');
                $now = Carbon::now('Asia/Manila');

                // Force integer (no decimals)
                $diff = (int) $now->diffInDays($due, false);

                if ($diff > 0) {
                    $daysRemaining = '<span class="badge bg-info">'.$diff.' day'.($diff > 1 ? 's' : '').' left</span>';
                } elseif ($diff === 0) {
                    $daysRemaining = '<span class="badge bg-warning">Due today</span>';
                } else {
                    $daysRemaining = '<span class="badge bg-danger">'.abs($diff).' day'.(abs($diff) > 1 ? 's' : '').' overdue</span>';
                }
            }


            $data[] = [
                'id'          => $borrow->id,
                'book_title'  => $borrow->book->book_title ?? 'N/A',
                'user_name'   => $borrow->user->fullname ?? 'N/A',
                'role'        => $roleHtml,
                'status'      => match ($borrow->status) {
                    'Approved' => '<span class="badge bg-success">Approved</span>',
                    'Pending'  => '<span class="badge bg-warning">Pending</span>',
                    default    => '<span class="badge bg-secondary">'.$borrow->status.'</span>',
                },
                'due_date'  => $borrow->due_date  ? '<pre>' . Carbon::parse($borrow->due_date)->timezone('Asia/Manila')->format('M d, Y h:i A') . '</pre>' : null,
                'days_left'   => $daysRemaining,
                'action'      => $actionHtml,
            ];
        }

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data'            => $data,
        ]);
    }

    public function deleteApprovedBorrowedBook($id)
    {
        try {
            // Find borrow record with its related book
            $borrow = BorrowBook::with('book')->findOrFail($id);

            // Only allow deleting if status is Approved
            if ($borrow->status !== 'Approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only approved borrow records can be deleted.'
                ], 400);
            }

            // Update book status and increase copies_available
            if ($borrow->book) {
                $book = $borrow->book;
                
                // Increase available copies
                $book->copies_available = ($book->copies_available ?? 0) + 1;
                
                // Ensure copies_available doesn't exceed total_copies
                if ($book->copies_available > $book->total_copies) {
                    $book->copies_available = $book->total_copies;
                }
                
                // If copies are now available, mark as Available
                if ($book->copies_available > 0) {
                    $book->book_status = 'Available';
                }
                
                $book->save();
            }

            // Send notification to user
            NotificationController::createNotification(
                $borrow->user_id,
                'return',
                'Book Returned',
                'Your borrowed book "' . $borrow->book->book_title . '" has been marked as returned. Thank you!',
                $borrow->id,
                'borrow_book'
            );

            // Send notification to admins
            $admins = RegisteredUsers::whereHas('roles', function($q) {
                $q->where('name', 'super-admin');
            })->get();

            foreach ($admins as $admin) {
                NotificationController::createNotification(
                    $admin->id,
                    'return',
                    'Book Returned',
                    $borrow->user->fullname . ' returned "' . $borrow->book->book_title . '"',
                    $borrow->id,
                    'borrow_book'
                );
            }

            // Delete the borrow record
            $borrow->delete();

            return response()->json([
                'success' => true,
                'message' => 'Approved borrow record deleted successfully. Book is now available.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete borrow record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export borrowed books to Excel/CSV
     */
    public function exportBorrowedBooks(Request $request)
    {
        $query = BorrowBook::with(['book', 'user'])->where('status', 'Approved');

        // Filter by grade level if provided
        if ($gradeLevel = $request->input('grade_level')) {
            $query->whereHas('user', function($q) use ($gradeLevel) {
                $q->where('grade_level', $gradeLevel);
            });
        }

        // Filter by role if provided
        if ($role = $request->input('role')) {
            $query->whereHas('user', function($q) use ($role) {
                $q->where('role', $role);
            });
        }

        $borrowedBooks = $query->orderBy('created_at', 'desc')->get();

        // Create CSV content
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="borrowed_books_' . date('Y-m-d_His') . '.csv"',
        ];

        $callback = function() use ($borrowedBooks) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Book Title',
                'Book Author',
                'ISBN',
                'Borrower Name',
                'Student/Faculty No',
                'Email',
                'Role',
                'Grade/Year Level',
                'Borrow Date',
                'Due Date',
                'Status',
                'Days Remaining/Overdue'
            ]);

            foreach ($borrowedBooks as $borrow) {
                $daysStatus = '';
                if ($borrow->due_date) {
                    $due = Carbon::parse($borrow->due_date);
                    $now = Carbon::now();
                    $diff = (int) $now->diffInDays($due, false);
                    
                    if ($diff > 0) {
                        $daysStatus = $diff . ' days left';
                    } elseif ($diff === 0) {
                        $daysStatus = 'Due today';
                    } else {
                        $daysStatus = abs($diff) . ' days overdue';
                    }
                }

                fputcsv($file, [
                    $borrow->book->book_title ?? 'N/A',
                    $borrow->book->book_author ?? 'N/A',
                    $borrow->book->book_isbn ?? 'N/A',
                    $borrow->user->fullname ?? 'N/A',
                    $borrow->user->student_no ?? $borrow->user->faculty_no ?? 'N/A',
                    $borrow->user->email ?? 'N/A',
                    $borrow->user->role ?? 'N/A',
                    $borrow->user->grade_level ?? 'N/A',
                    $borrow->created_at ? $borrow->created_at->format('Y-m-d H:i:s') : 'N/A',
                    $borrow->due_date ? Carbon::parse($borrow->due_date)->format('Y-m-d H:i:s') : 'N/A',
                    $borrow->status,
                    $daysStatus
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Reject a borrow request with reason
     */
    public function reject(Request $request, $id)
    {
        $borrow = BorrowBook::with('book', 'user')->findOrFail($id);

        $reason = $request->input('reason', 'No reason provided');

        // Send notification to user with rejection reason
        NotificationController::createNotification(
            $borrow->user_id,
            'borrow',
            'Borrow Request Rejected',
            'Your request to borrow "' . $borrow->book->book_title . '" has been rejected. Reason: ' . $reason,
            $borrow->id,
            'borrow_book'
        );

        // Delete the borrow request
        $borrow->delete();

        return response()->json([
            'success' => true,
            'message' => 'Borrow request rejected and user notified.'
        ]);
    }
}
