<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BooksList;
use App\Models\RegisteredUsers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $totalBooks = BooksList::count();
        $availableBooks = BooksList::where('book_status', 'Available')->count();
        $borrowedBooks = BooksList::where('book_status', 'Borrowed')->count();
        $reservedBooks = BooksList::where('book_status', 'Reserved')->count();
        $removedBooks = BooksList::where('book_status', 'Removed')->count();

        $facultyCount = RegisteredUsers::where('role', 'faculty')->count();
        $studentCount = RegisteredUsers::where('role', 'student')->count();

        // Get user-specific borrowing stats for students and faculty
        $myBorrowedCount = 0;
        $myPendingCount = 0;
        $myOverdueCount = 0;
        
        if ($user->hasRole('student') || $user->hasRole('faculty')) {
            $myBorrowedCount = \App\Models\BorrowBook::where('user_id', $user->id)
                ->where('status', 'Approved')
                ->count();
            
            $myPendingCount = \App\Models\BorrowBook::where('user_id', $user->id)
                ->where('status', 'Pending')
                ->count();
            
            $myOverdueCount = \App\Models\BorrowBook::where('user_id', $user->id)
                ->where('status', 'Approved')
                ->where('due_date', '<', now())
                ->count();
        }

        return view('Dashboard.dashboard', compact(
            'totalBooks', 'availableBooks', 'borrowedBooks', 'reservedBooks', 'removedBooks',
            'facultyCount', 'studentCount', 'myBorrowedCount', 'myPendingCount', 'myOverdueCount'
        ));
    }

    public function getBooksData(Request $request)
    {
        $type = $request->query('type');

        $statusMap = [
            'available' => 'Available',
            'borrowed'  => 'Borrowed',
            'reserved'  => 'Reserved',
            'removed'   => 'Removed',
        ];

        $query = BooksList::query();

        if (array_key_exists($type, $statusMap)) {
            $query->where('book_status', $statusMap[$type]);
        }

        $books = $query->get(['book_id', 'book_title', 'book_author', 'book_status']);

        return response()->json([
            'success' => true,
            'data' => $books
        ]);
    }

    public function getUsersData(Request $request)
    {
        $type = $request->query('type');

        $roleMap = [
            'faculty' => 'faculty',
            'student' => 'student',
        ];

        $query = RegisteredUsers::query();

        if (array_key_exists($type, $roleMap)) {
            $query->where('role', $roleMap[$type]);
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid user type']);
        }

        // Select needed fields for display
        $users = $query->get(['id', 'fullname', 'email', 'role']);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
}
