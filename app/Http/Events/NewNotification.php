<?php

// app/Events/NewNotification.php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewNotification implements ShouldBroadcast
{
use Dispatchable, InteractsWithSockets, SerializesModels;

public $notification;

public function __construct($notification)
{
$this->notification = $notification;
}

public function broadcastOn()
{
return new Channel('user-notifications.'.$this->notification->user_id);
}

public function broadcastAs()
{
return 'new-notification';
}
}