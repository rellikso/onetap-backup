<?php

namespace App\Events;

use App\Models\User;
use App\Services\PusherService;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserAuthenticated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function broadcastOn()
    {
        return new Channel(env('PUSHER_CHANNEL'));
    }

    public function broadcastAs()
    {
        return 'UserAuthenticated';
    }

    public function broadcastWith()
    {
        return ['token' => $this->token];
    }

    public function sendToPusher()
    {
        $pusherService = new PusherService();
        $pusherService->trigger(env('PUSHER_CHANNEL'), 'UserAuthenticated', ['token' => $this->token]);
    }}
