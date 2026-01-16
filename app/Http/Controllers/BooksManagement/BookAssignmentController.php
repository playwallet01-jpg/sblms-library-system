<?php

namespace App\Http\Controllers\BooksManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BooksList;
use App\Models\BorrowBook;
use App\Models\RegisteredUsers;
use Carbon\Carbon;
use App\Http\Controllers\Notifications\NotificationController;

class BookAssignmentController extends Controller
{
    public function index()
    {
        return view('BooksManagement.BookAssignmentView');
    }

    /**
     * Search for a book by ISBN or accession number (for scanning)
     */
    public function searchBook(Request $request)
    {
        $query = $request->input('query');
        
        $book = BooksList::where('book_isbn', $query)
            ->orWhere('accession_number', $query)
            ->orWhere('book_id', $query)
            ->first();

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ]);
        }

        return response()->json([
            'success' => true,
            'book' => [
                'id' => $book->book_id,
                'title' => $book->book_title,
                'subtitle' => $book->subtitle,
                'author' => $book->book_author,
                'isbn' => $book->book_isbn,
                'call_number' => $book->call_number,
                'status' => $book->book_status,
                'copies_available' => $book->copies_available ?? 1,
                'image' => $book->book_cimage
            ]
        ]);
    }

    /**
     * Search for a student by student number or name
     */
    public function searchStudent(Request $request)
    {
        $query = $request->input('query');
        
        $students = RegisteredUsers::where('account_status', 'Approved')
            ->where(function($q) use ($query) {
                $q->where('student_no', 'like', "%{$query}%")
                  ->orWhere('faculty_no', 'like', "%{$query}%")
                  ->orWhere('fullname', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get();

        $results = $students->map(function($student) {
            return [
                'id' => $student->id,
                'fullname' => $student->fullname,
                'student_no' => $student->student_no ?? $student->faculty_no,
                'email' => $student->email,
                'role' => $student->role,
                'grade_level' => $student->grade_level
            ];
        });

        return response()->json([
            'success' => true,
            'students' => $results
        ]);
    }

    /**
     * Assign a book to a student (in-person borrowing)
     */
    public function assignBook(Request $request)
    {
        $request->validate([
            'book_id' => 'required',
            'student_id' => 'required|exists:registered_users,id'
        ]);

        $book = BooksList::find($request->book_id);
        $student = RegisteredUsers::find($request->student_id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }

        if ($book->book_status === 'Borrowed' || ($book->copies_available ?? 1) <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'This book is not available for borrowing'
            ], 400);
        }

        // Check if student already has this book borrowed
        $existingBorrow = BorrowBook::where('book_id', $book->book_id)
            ->where('user_id', $student->id)
            ->where('status', 'Approved')
            ->first();

        if ($existingBorrow) {
            return response()->json([
                'success' => false,
                'message' => 'This student already has this book borrowed'
            ], 400);
        }

        // Calculate due date based on role
        if ($student->role === 'Student') {
            $dueDate = Carbon::now()->addWeek();
        } else {
            $dueDate = Carbon::now()->addMonth();
        }

        // Create borrow record (already approved since it's in-person)
        $borrow = BorrowBook::create([
            'book_id' => $book->book_id,
            'user_id' => $student->id,
            'status' => 'Approved',
            'approved_at' => now(),
            'due_date' => $dueDate
        ]);

        // Update book status
        $book->book_status = 'Borrowed';
        if ($book->copies_available !== null) {
            $book->copies_available = max(0, $book->copies_available - 1);
        }
        $book->save();

        // Send notification to student
        NotificationController::createNotification(
            $student->id,
            'borrow',
            'Book Assigned',
            'The book "' . $book->book_title . '" has been assigned to you. Due date: ' . $dueDate->format('M d, Y'),
            $borrow->id,
            'borrow_book'
        );

        return response()->json([
            'success' => true,
            'message' => 'Book successfully assigned to ' . $student->fullname,
            'borrow' => [
                'id' => $borrow->id,
                'book_title' => $book->book_title,
                'student_name' => $student->fullname,
                'due_date' => $dueDate->format('M d, Y h:i A')
            ]
        ]);
    }
}
