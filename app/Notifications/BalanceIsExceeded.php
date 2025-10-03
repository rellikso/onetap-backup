<?php

namespace App\Notifications;

use App\Models\Tariffs;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class BalanceIsExceeded extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
        $url = 'https://turbosms.ua/credits/add.html';

        return TelegramMessage::create()
            // Optional recipient user id.
            ->to(env('TELEGRAM_RECIPIENT_CHAT_ID'))
            // Markdown supported.
            ->content(__('telegram-bot.balance_exceeded'))

            // (Optional) Blade template for the content.
            // ->view('notification', ['url' => $url])

            // (Optional) Inline Buttons
            ->button(__('telegram-bot.balance_exceeded_button_title'), $url);
        //->button('Download Invoice', $url)
        // (Optional) Inline Button with callback. You can handle callback in your bot instance
        //->buttonWithCallback('Confirm', 'confirm_invoice ' . $this->preorder->id);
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
