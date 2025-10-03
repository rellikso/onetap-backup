<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Api;
use App\Models\User;
use App\Events\UserAuthenticated;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $telegram = new Api(env('TELEGRAM_AUTH_BOT_TOKEN'));
        $update = $telegram->getWebhookUpdate();

        $message = $update->getMessage();
        if (!$message) {
            return response()->json(['message' => 'No message'], 200);
        }

        $chatId = $message->getChat()->getId();
        $text = $message->getText();

        if ($text && str_starts_with($text, '/start auth_')) {
            $telegram->sendMessage([
                'chat_id' => $chatId,
                'text' => __('Please share your phone number'),
                'reply_markup' => json_encode([
                    'keyboard' => [
                        [[
                            'text' => __('Share number'),
                            'request_contact' => true,
                        ]],
                    ],
                    'resize_keyboard' => true,
                    'one_time_keyboard' => true,
                ]),
            ]);

            return response()->json(['chatId' => $chatId], 200);
        }

        if ($message->getContact()) {
            $contact = $message->getContact();
            $chatId = $message->getFrom()->getId();
            $phone = preg_replace('/[^\d\+]/', '', $contact->getPhoneNumber());
            $userId = $contact->getUserId();
            $fullUser = $telegram->getChat(['chat_id' => $userId]);
            $username = $fullUser->get('username');

            $user = User::where('phone', $phone)->first();
            $tgUser = User::where('tg_id', $chatId)->first();

            if (!$user) {
                $user = User::create([
                    'phone' => $phone,
                    'name' => trim($contact->getFirstName() . ' ' . $contact->getLastName()),
                    'tg_id' => $chatId,
                    'tg_nick' => $username,
                ]);
            } else {
                if (!$tgUser) {
                    if (!$user->name) {
                        $user->name = trim($contact->getFirstName() . ' ' . $contact->getLastName());
                    }

                    $user->tg_id = $chatId;

                    if ($user->tg_nick !== $username) {
                        $user->tg_nick = $username;
                    }

                    $user->save();
                } else {
                    if ($user->id !== $tgUser->id) {
                        return response()->json(['message' => 'User having the same tg_id but different phone mumber already exists'], 200);
                    }
                }
            }

            $tokenName = 'login_token';
            $token = $user->createToken($tokenName)->plainTextToken;

            try {
                $event = new UserAuthenticated($token);
                $event->sendToPusher();

                $telegram->sendMessage([
                    'chat_id' => $chatId,
                    'text' => __('You have successfully logged in! You can return to the site.'),
                    'reply_markup' => json_encode(['remove_keyboard' => true]),
                ]);

                return response()->json(['status' => 'ok']);
            } catch (\Exception $e) {
                Log::error('Error dispatching event: ' . $e->getMessage());
            }
        }

        return response()->json(['message' => 'No relevant data'], 200);
    }
}
