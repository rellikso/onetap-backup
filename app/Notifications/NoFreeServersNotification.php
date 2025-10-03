<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class NoFreeServersNotification extends Notification
{
    use Queueable;

    public $userData;

    /**
     * Create a new notification instance.
     */
    public function __construct($userData)
    {
        $this->userData = $userData;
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
        $message = __('telegram-bot.no_free_servers_left_phone', ['phone' => $this->userData['phone']]);;

        if ($this->userData['name']) {
            $message = __('telegram-bot.no_free_servers_left_phone_name', ['name' => $this->userData['name'], 'phone' => $this->userData['phone']]);;
        }

        if (array_key_exists('tariff', $this->userData) && $this->userData['tariff']) {
            $message = __('telegram-bot.no_free_servers_left_phone_tariff', ['tariff' => $this->userData['tariff'], 'phone' => $this->userData['phone']]);;
        }

        if ($this->userData['name'] && array_key_exists('tariff', $this->userData) && $this->userData['tariff']) {
            $message = __('telegram-bot.no_free_servers_left_phone_name_tariff', ['name' => $this->userData['name'], 'tariff' => $this->userData['tariff'], 'phone' => $this->userData['phone']]);;
        }

        return TelegramMessage::create()
            // Optional recipient user id.
            ->to(env('TELEGRAM_RECIPIENT_CHAT_ID'))
            ->content($message);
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
