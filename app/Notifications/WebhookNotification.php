<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class WebhookNotification extends Notification
{
    use Queueable;

    public $url;
    public $notificationBody;

    /**
     * Create a new notification instance.
     */
    public function __construct($url, $notificationBody)
    {
        $this->url = $url;
        $this->notificationBody = $notificationBody;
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
        $message = $this->url;

        if (!empty($this->notificationBody)) {
            $notificationBody = json_decode($this->notificationBody, true);
            if (is_array($notificationBody)) {
                foreach ($notificationBody as $key => $value) {
                    $message .= "\n" . $key . ': ' . $value;
                }
            } else {
                $message .= "\n" . $this->notificationBody;
            }
        }

        return TelegramMessage::create()
            // Optional recipient user id.
            ->to(env('TELEGRAM_RECIPIENT_CHAT_ID'))
            // Markdown supported.
            ->content($message);

            // (Optional) Blade template for the content.
            // ->view('notification', ['url' => $url])

            // (Optional) Inline Buttons
            //->button(__('telegram-bot.process_partnership_request_button_title'), $url);
        //->button('Download Invoice', $url)
        // (Optional) Inline Button with callback. You can handle callback in your bot instance
        //->buttonWithCallback('Confirm', 'confirm_invoice ' . $this->betatester->id);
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
