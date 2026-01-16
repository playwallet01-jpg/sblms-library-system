<?php

namespace App\Http\Controllers\BrowseBook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BooksList;
use App\Models\BorrowBook;
use App\Models\RegisteredUsers;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Notifications\NotificationController;

class BrowseBookController extends Controller
{
    public function index(Request $request)
    {
        $query = BooksList::query();

        // Status filter (default to Available if not specified)
        if ($request->has('status') && $request->status) {
            $query->where('book_status', $request->status);
        }

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('book_title', 'LIKE', "%$search%")
                ->orWhere('book_author', 'LIKE', "%$search%")
                ->orWhere('book_genre', 'LIKE', "%$search%")
                ->orWhere('book_isbn', 'LIKE', "%$search%")
                ->orWhere('call_number', 'LIKE', "%$search%");
            });
        }

        // Genre filter
        if ($request->has('genre') && $request->genre) {
            $query->where('book_genre', $request->genre);
        }

        // Sort filter
        $sort = $request->get('sort', 'title_asc');
        switch ($sort) {
            case 'title_desc':
                $query->orderBy('book_title', 'desc');
                break;
            case 'author_asc':
                $query->orderBy('book_author', 'asc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'title_asc':
            default:
                $query->orderBy('book_title', 'asc');
                break;
        }

        $books = $query->paginate(12);

        // Get current user's pending/approved borrow requests
        $userBorrows = $this->getUserActiveBorrows(Auth::id());

        if ($request->ajax()) {
            return response()->json([
                'html' => view('BrowseBook.BrowseBookView', compact('books', 'userBorrows'))->render()
            ]);
        }

        return view('BrowseBook.BrowseBookView', compact('books', 'userBorrows'));
    }


    public function viewDetails($id)
    {
        $book = BooksList::findOrFail($id);

        $userBorrows = $this->getUserActiveBorrows(Auth::id());

        return view('BrowseBook.BookDetailsView', compact('book', 'userBorrows'));
    }

    private function getUserActiveBorrows($userId)
    {
        return BorrowBook::where('user_id', $userId)
            ->where('status', 'Pending')
            ->pluck('book_id')
            ->toArray();
    }

    public function borrow($id)
    {
        $book = BooksList::findOrFail($id);

        $activeBorrows = BorrowBook::where('user_id', Auth::id())
            ->whereIn('status', ['Pending', 'Approved'])
            ->count();

        if (Auth::user()->role === 'Faculty') {
            // Faculty: max 4 books
            if ($activeBorrows >= 4) {
                return redirect()->back()->with('error', 'As a Faculty member, you can only borrow up to 4 books at a time.');
            }
        } else {
            // Students/others: max 3 books
            if ($activeBorrows >= 3) {
                return redirect()->back()->with('error', 'You can only borrow up to 3 books at a time.');
            }
        }

        $alreadyRequested = BorrowBook::where('user_id', Auth::id())
            ->where('book_id', $id)
            ->whereIn('status', ['Pending', 'Approved'])
            ->exists();

        if ($alreadyRequested) {
            return redirect()->back()->with('error', 'You have already requested this book.');
        }

        $borrow = BorrowBook::create([
            'book_id' => $book->book_id,
            'user_id' => Auth::id(),
            'status' => 'Pending',
        ]);

        // Notify all admins about new borrow request
        $admins = RegisteredUsers::whereHas('roles', function($query) {
            $query->where('name', 'super-admin');
        })->get();

        foreach ($admins as $admin) {
            NotificationController::createNotification(
                $admin->id,
                'borrow',
                'New Borrow Request',
                Auth::user()->fullname . ' requested to borrow "' . $book->book_title . '"',
                $borrow->id,
                'borrow_book'
            );
        }

        return redirect()->route('browsebook.index')->with('success', 'Borrow request submitted. Please wait for admin approval.');
    }

    public function myBorrows()
    {
        $borrows = BorrowBook::with('book')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('BrowseBook.MyBorrowsView', compact('borrows'));
    }


}
