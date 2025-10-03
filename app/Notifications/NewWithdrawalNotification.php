<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class NewWithdrawalNotification extends Notification
{
    use Queueable;

    public $withrawal;

    /**
     * Create a new notification instance.
     */
    public function __construct($withdrawal)
    {
        $this->withdrawal = $withdrawal;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['telegram'];
    }


    /**
     * Get the telegram representation of the notification.
     */
    public function toTelegram($notifiable)
    {
        $url = url('/admin/withdrawals/' . $this->withdrawal->id . '/edit');

        $user = User::find($this->withdrawal->user_id, ['phone']);

        return TelegramMessage::create()
            // Optional recipient user id.
            ->to(env('TELEGRAM_RECIPIENT_CHAT_ID'))
            // Markdown supported.
            ->content(__('telegram-bot.withdrawal', [
                'name' => $this->withdrawal->card_holder_name,
                'phone' => $user->phone,
                'status' => $this->withdrawal->status,
            ]))

            // (Optional) Blade template for the content.
            // ->view('notification', ['url' => $url])

            // (Optional) Inline Buttons
            ->button(__('telegram-bot.withdrawal_button_title'), $url);
        //->button('Download Invoice', $url)
        // (Optional) Inline Button with callback. You can handle callback in your bot instance
        //->buttonWithCallback('Confirm', 'confirm_invoice ' . $this->withdrawal->id);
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
