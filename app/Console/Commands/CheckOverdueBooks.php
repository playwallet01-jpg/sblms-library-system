<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BorrowBook;
use App\Models\RegisteredUsers;
use App\Http\Controllers\Notifications\NotificationController;
use Carbon\Carbon;

class CheckOverdueBooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'books:check-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for overdue books and notify admins';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for overdue books...');

        // Get all approved borrows that are past due date
        $overdueBooks = BorrowBook::with(['book', 'user'])
            ->where('status', 'Approved')
            ->where('due_date', '<', Carbon::now())
            ->get();

        if ($overdueBooks->isEmpty()) {
            $this->info('No overdue books found.');
            return 0;
        }

        // Get all admins
        $admins = RegisteredUsers::whereHas('roles', function($query) {
            $query->where('name', 'super-admin');
        })->get();

        $count = 0;
        foreach ($overdueBooks as $borrow) {
            $daysOverdue = Carbon::now()->diffInDays($borrow->due_date);
            
            // Notify each admin about overdue book
            foreach ($admins as $admin) {
                NotificationController::createNotification(
                    $admin->id,
                    'overdue',
                    'Overdue Book Alert',
                    $borrow->user->fullname . ' has not returned "' . $borrow->book->book_title . '" - ' . $daysOverdue . ' days overdue',
                    $borrow->id,
                    'borrow_book'
                );
            }

            // Also notify the borrower
            NotificationController::createNotification(
                $borrow->user_id,
                'overdue',
                'Book Overdue',
                'Your borrowed book "' . $borrow->book->book_title . '" is ' . $daysOverdue . ' days overdue. Please return it as soon as possible.',
                $borrow->id,
                'borrow_book'
            );

            $count++;
            $this->line("Notified about: {$borrow->book->book_title} - {$daysOverdue} days overdue");
        }

        $this->info("Successfully processed {$count} overdue books.");
        return 0;
    }
}
