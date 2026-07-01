<?php

namespace App\Notifications;

use App\Models\WalletHistory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TranferAmountNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $tries = 3; // Auto retry

    private WalletHistory $history;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        WalletHistory $history,
    ) {
        $this->history = $history;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $depositor = $this->history->depositor->name ?? '';
        $receiver = $this->history->receiver->name ?? '';

        return (new MailMessage)
            ->line('Transferd Waller Amont.')
            ->line('Sender: '.$depositor)
            ->line('Receiver: '.$receiver)
            ->line('Amount: '.$this->history->amount)
            ->line('Date: '.$this->history->created_at)
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
