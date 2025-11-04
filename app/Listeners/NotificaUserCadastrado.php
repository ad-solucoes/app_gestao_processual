<?php

namespace App\Listeners;

use App\Events\OrderShipped;
use App\Notifications\NotificaUser;

use App\User;

class NotificaUserCadastrado
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\OrderShipped  $event
     * @return void
     */
    public function handle(OrderShipped $event)
    {
        $user = User::find($event->user->id);
        $user->notify(new NotificaUser($user));
    }
}