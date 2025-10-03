<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Telegram\Bot\Api;

class CheckTelegramWebhook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-telegram-webhook';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checking and installing Telegram Webhook if it is missing or out of date.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $telegram = new Api(env('TELEGRAM_AUTH_BOT_TOKEN'));
        $expectedUrl = route('telegram.webhook');

        $info = $telegram->getWebhookInfo();
        $currentUrl = $info['url'] ?? null;

        $this->info('Current Webhook: ' . ($currentUrl ?: 'not set.'));

        if ($currentUrl !== $expectedUrl) {
            $this->warn('Webhook does not match. Reinstalling...');

            $result = $telegram->setWebhook(['url' => $expectedUrl]);

            if ($result) {
                $this->info('Webhook installed successfully: ' . $expectedUrl);
            } else {
                $this->error('Failed to set webhook.');
            }
        } else {
            $this->info('Webhook is already installed correctly.');
        }

        return 0;
    }
}
