<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class CharityCreatedNotification extends Notification
{
    use Queueable;

    protected $charity;

    public function __construct($charity)
    {
        $this->charity = $charity;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'charity',
            'message' => "New charity '{$this->charity->name}' created.",
            'url' => url('/charities/' . $this->charity->id),
        ];
    }


    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
