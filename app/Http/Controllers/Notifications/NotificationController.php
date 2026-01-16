<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function getNotifications()
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'notifications' => [],
                'unread_count' => 0
            ]);
        }
        
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->is_read = true;
        $notification->save();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ]);
        }
        
        Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read'
        ]);
    }

    public static function createNotification($userId, $type, $title, $message, $relatedId = null, $relatedType = null)
    {
        Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_id' => $relatedId,
            'related_type' => $relatedType,
        ]);
    }

    /**
     * Check for overdue books and create notifications (called via AJAX)
     */
    public function checkOverdue()
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['success' => false]);
        }

        $overdueBooks = \App\Models\BorrowBook::with(['book', 'user'])
            ->where('status', 'Approved')
            ->where('due_date', '<', \Carbon\Carbon::now())
            ->get();

        $newNotifications = 0;

        foreach ($overdueBooks as $borrow) {
            $daysOverdue = \Carbon\Carbon::now()->diffInDays($borrow->due_date);
            
            // Check if notification already exists for this overdue (within last 24 hours)
            $existingNotification = Notification::where('user_id', $user->id)
                ->where('type', 'overdue')
                ->where('related_id', $borrow->id)
                ->where('created_at', '>', \Carbon\Carbon::now()->subDay())
                ->exists();

            if (!$existingNotification) {
                // If user is admin, notify about all overdue books
                if ($user->hasRole('super-admin')) {
                    self::createNotification(
                        $user->id,
                        'overdue',
                        'Overdue Book Alert',
                        $borrow->user->fullname . ' has not returned "' . $borrow->book->book_title . '" - ' . $daysOverdue . ' days overdue',
                        $borrow->id,
                        'borrow_book'
                    );
                    $newNotifications++;
                }
                // If user is the borrower, notify them
                elseif ($borrow->user_id == $user->id) {
                    self::createNotification(
                        $user->id,
                        'overdue',
                        'Book Overdue',
                        'Your borrowed book "' . $borrow->book->book_title . '" is ' . $daysOverdue . ' days overdue. Please return it as soon as possible.',
                        $borrow->id,
                        'borrow_book'
                    );
                    $newNotifications++;
                }
            }
        }

        return response()->json([
            'success' => true,
            'new_notifications' => $newNotifications
        ]);
    }
}
