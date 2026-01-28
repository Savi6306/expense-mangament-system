<?php

namespace App\Notifications;

use App\Models\Expense;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ExpenseRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $expense;
    public $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct(Expense $expense)
    {
        $this->expense = $expense;
        $this->reason = $expense->rejection_reason;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $amount = number_format($this->expense->amount, 2);
        $date = $this->expense->expense_date->format('M d, Y');
        
        return (new MailMessage)
            ->subject('Expense Rejected - ' . config('app.name'))
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your expense submission has been rejected.')
            ->line('**Expense Details:**')
            ->line('- **Amount:** ₹' . $amount)
            ->line('- **Category:** ' . $this->expense->category->name)
            ->line('- **Date:** ' . $date)
            ->line('- **Description:** ' . ($this->expense->description ?? 'N/A'))
            ->line('**Rejection Reason:**')
            ->line($this->reason ?? 'No reason provided.')
            ->line('- **Rejected By:** ' . $this->expense->approver->name ?? 'Manager')
            ->line('- **Rejected At:** ' . now()->format('M d, Y h:i A'))
            ->action('View Expense', route('employee.expenses.show', $this->expense->id))
            ->line('Please review the reason and submit a corrected expense if needed.')
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'expense_rejected',
            'expense_id' => $this->expense->id,
            'title' => 'Expense Rejected',
            'message' => 'Your expense of ₹' . number_format($this->expense->amount, 2) . ' has been rejected.',
            'reason' => $this->reason,
            'amount' => $this->expense->amount,
            'category' => $this->expense->category->name,
            'rejected_by' => $this->expense->approver->name ?? 'Manager',
            'rejected_at' => now(),
            'link' => route('employee.expenses.show', $this->expense->id),
        ];
    }

    /**
     * Get the notification's database type.
     */
    public function databaseType(object $notifiable): string
    {
        return 'expense-rejected';
    }
}