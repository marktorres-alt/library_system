<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Borrowing;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\OverdueNotification;

class NotifyOverdueBooks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify:overdue-books';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications for overdue books';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting overdue books notification process...');
        
        // Get all overdue borrowings
        $overdueBorrowings = Borrowing::with(['member', 'book'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();

        if ($overdueBorrowings->isEmpty()) {
            $this->info('No overdue books found.');
            return 0;
        }

        $notifiedCount = 0;
        $totalFines = 0;

        foreach ($overdueBorrowings as $borrowing) {
            $daysOverdue = now()->diffInDays($borrowing->due_date);
            $fineAmount = $daysOverdue * 10; // ₱10 per day

            // Send notification to member
            try {
                Mail::to($borrowing->member->email)->send(
                    new OverdueNotification($borrowing, $daysOverdue, $fineAmount)
                );
                
                $this->line("Notified {$borrowing->member->name} about overdue book: {$borrowing->book->title}");
                $notifiedCount++;
                $totalFines += $fineAmount;
                
            } catch (\Exception $e) {
                $this->error("Failed to notify {$borrowing->member->email}: {$e->getMessage()}");
            }
        }

        $this->info("Overdue notification process completed:");
        $this->line("- Total overdue books: {$overdueBorrowings->count()}");
        $this->line("- Members notified: {$notifiedCount}");
        $this->line("- Total potential fines: ₱" . number_format($totalFines, 2));
        
        return $notifiedCount;
    }
}
