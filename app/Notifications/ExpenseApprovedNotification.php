<?php

namespace App\Notifications;

use App\Models\Expense;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ExpenseApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $expense;

    /**
     * Create a new notification instance.
     */
    public function __construct(Expense $expense)
    {
        $this->expense = $expense;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database']; // You can also add 'broadcast' if using websockets
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $amount = number_format($this->expense->amount, 2);
        $date = $this->expense->expense_date->format('M d, Y');
        
        return (new MailMessage)
            ->subject('Expense Approved - ' . config('app.name'))
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your expense has been approved.')
            ->line('**Expense Details:**')
            ->line('- **Amount:** ₹' . $amount)
            ->line('- **Category:** ' . $this->expense->category->name)
            ->line('- **Date:** ' . $date)
            ->line('- **Description:** ' . ($this->expense->description ?? 'N/A'))
            ->line('- **Approved By:** ' . $this->expense->approver->name ?? 'Manager')
            ->line('- **Approved At:** ' . now()->format('M d, Y h:i A'))
            ->action('View Expense', route('employee.expenses.show', $this->expense->id))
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
            'type' => 'expense_approved',
            'expense_id' => $this->expense->id,
            'title' => 'Expense Approved',
            'message' => 'Your expense of ₹' . number_format($this->expense->amount, 2) . ' has been approved.',
            'amount' => $this->expense->amount,
            'category' => $this->expense->category->name,
            'approved_by' => $this->expense->approver->name ?? 'Manager',
            'approved_at' => now(),
            'link' => route('employee.expenses.show', $this->expense->id),
        ];
    }

    /**
     * Get the notification's database type.
     */
    public function databaseType(object $notifiable): string
    {
        return 'expense-approved';
    }
}