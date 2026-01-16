<?php

namespace App\Http\Controllers\BooksManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookRecommendation;
use App\Models\RegisteredUsers;
use App\Http\Controllers\Notifications\NotificationController;

class BookRecommendationController extends Controller
{
    public function index()
    {
        return view('BooksManagement.BookRecommendationsView');
    }

    public function getRecommendations(Request $request)
    {
        $user = auth()->user();
        
        $query = BookRecommendation::with('faculty');

        // Faculty can only see their own recommendations
        if ($user->hasRole('faculty')) {
            $query->where('faculty_id', $user->id);
        }

        $totalData = $query->count();

        // Search filter
        if ($search = $request->input('search.value')) {
            $query->where(function($q) use ($search) {
                $q->where('book_title', 'like', "%{$search}%")
                  ->orWhere('book_author', 'like', "%{$search}%")
                  ->orWhere('book_isbn', 'like', "%{$search}%");
            });
        }

        $totalFiltered = $query->count();

        // Ordering
        $query->orderBy('created_at', 'desc');

        // Pagination
        $recommendations = $query->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get();

        $data = $recommendations->map(function ($rec) use ($user) {
            $statusBadge = match($rec->status) {
                'pending' => '<span class="badge bg-warning">Pending</span>',
                'approved' => '<span class="badge bg-success">Approved</span>',
                'rejected' => '<span class="badge bg-danger">Rejected</span>',
                default => '<span class="badge bg-secondary">' . $rec->status . '</span>'
            };

            $actions = '';
            if ($user->hasRole('super-admin') && $rec->status === 'pending') {
                $actions = '
                    <div class="dropdown">
                        <button class="btn btn-sm btn-icon btn-text-secondary dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="ti ti-dots-vertical"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item text-success" href="javascript:void(0);" onclick="approveRecommendation(' . $rec->id . ')">
                                <i class="ti ti-check me-1"></i> Approve
                            </a>
                            <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="rejectRecommendation(' . $rec->id . ')">
                                <i class="ti ti-x me-1"></i> Reject
                            </a>
                        </div>
                    </div>
                ';
            }

            return [
                'book_title' => $rec->book_title,
                'book_author' => $rec->book_author ?? 'N/A',
                'book_isbn' => $rec->book_isbn ?? 'N/A',
                'publisher' => $rec->publisher ?? 'N/A',
                'faculty_name' => $rec->faculty->fullname ?? 'N/A',
                'reason' => $rec->reason ?? 'N/A',
                'status' => $statusBadge,
                'created_at' => $rec->created_at->format('M d, Y'),
                'action' => $actions
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $totalFiltered,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_title' => 'required|string|max:255',
            'book_author' => 'nullable|string|max:255',
            'book_isbn' => 'nullable|string|max:50',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'reason' => 'nullable|string'
        ]);

        $user = auth()->user();

        $recommendation = BookRecommendation::create([
            'faculty_id' => $user->id,
            'book_title' => $request->book_title,
            'book_author' => $request->book_author,
            'book_isbn' => $request->book_isbn,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        // Notify all admins
        $admins = RegisteredUsers::whereHas('roles', function($q) {
            $q->where('name', 'super-admin');
        })->get();

        foreach ($admins as $admin) {
            NotificationController::createNotification(
                $admin->id,
                'recommendation',
                'New Book Recommendation',
                $user->fullname . ' recommended the book "' . $request->book_title . '"',
                $recommendation->id,
                'book_recommendation'
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Book recommendation submitted successfully!'
        ]);
    }

    public function approve($id)
    {
        $recommendation = BookRecommendation::findOrFail($id);
        $recommendation->status = 'approved';
        $recommendation->save();

        // Notify faculty
        NotificationController::createNotification(
            $recommendation->faculty_id,
            'recommendation',
            'Recommendation Approved',
            'Your book recommendation "' . $recommendation->book_title . '" has been approved!',
            $recommendation->id,
            'book_recommendation'
        );

        return response()->json([
            'success' => true,
            'message' => 'Recommendation approved successfully!'
        ]);
    }

    public function reject(Request $request, $id)
    {
        $recommendation = BookRecommendation::findOrFail($id);
        $recommendation->status = 'rejected';
        $recommendation->admin_notes = $request->input('reason', '');
        $recommendation->save();

        // Notify faculty
        NotificationController::createNotification(
            $recommendation->faculty_id,
            'recommendation',
            'Recommendation Rejected',
            'Your book recommendation "' . $recommendation->book_title . '" was rejected. Reason: ' . ($request->input('reason') ?: 'No reason provided'),
            $recommendation->id,
            'book_recommendation'
        );

        return response()->json([
            'success' => true,
            'message' => 'Recommendation rejected.'
        ]);
    }
}
