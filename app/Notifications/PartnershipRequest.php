<?php

namespace App\Notifications;

use App\Models\SiteIndustries;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class PartnershipRequest extends Notification
{
    use Queueable;

    public $partnershipRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct($partnershipRequest)
    {
        $this->partnershipRequest = $partnershipRequest;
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
        $url = url('/admin/partnership-requests/' . $this->partnershipRequest->id . '/edit');

        return TelegramMessage::create()
            // Optional recipient user id.
            ->to(env('TELEGRAM_RECIPIENT_CHAT_ID'))
            // Markdown supported.
            ->content(__('telegram-bot.partnership_request_message', [
                'name' => $this->partnershipRequest->name,
                'phone' => $this->partnershipRequest->phone,
                'url' => $this->partnershipRequest->url,
                'message' => $this->partnershipRequest->message,
                'status' => $this->partnershipRequest->status,
            ]))

            // (Optional) Blade template for the content.
            // ->view('notification', ['url' => $url])

            // (Optional) Inline Buttons
            ->button(__('telegram-bot.process_partnership_request_button_title'), $url);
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
