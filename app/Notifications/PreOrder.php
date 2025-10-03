<?php

namespace App\Notifications;

use App\Models\SiteIndustries;
use App\Models\Tariffs;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\Telegram\TelegramMessage;

class PreOrder extends Notification
{
    use Queueable;

    public $preOrder;

    /**
     * Create a new notification instance.
     */
    public function __construct($preOrder)
    {
        $this->preorder = $preOrder;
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
        $url = url('/admin/pre-orders/' . $this->preorder->id . '/edit');

        if ($this->preorder->tariff_id) {
            $tariff = Tariffs::with('translations')
                ->find($this->preorder->tariff_id)
                ->translate(app()->currentLocale());

            $tariff = json_decode(json_encode($tariff), true);
        } else {
            $tariff['name'] = __('telegram-bot.no_tariff');
        }

        return TelegramMessage::create()
            // Optional recipient user id.
            ->to(env('TELEGRAM_RECIPIENT_CHAT_ID'))
            // Markdown supported.
            ->content(__('telegram-bot.message', [
                'name' => $this->preorder->name,
                'phone' => $this->preorder->phone,
                'tariff' => $tariff['name'],
                'message' => $this->preorder->message,
                'status' => $this->preorder->status,
            ]))

            // (Optional) Blade template for the content.
            // ->view('notification', ['url' => $url])

            // (Optional) Inline Buttons
            ->button(__('telegram-bot.process_preorder_button_title'), $url);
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
