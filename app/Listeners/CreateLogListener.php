<?php

namespace App\Listeners;

use App\Events\UserRetrieved;
use Illuminate\Support\Facades\Log;

class CreateLogListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserRetrieved $event): void
    {
        Log::info('User retrieved from listener: ' . $event->user->name);
    }

    // public function createLog(UserRetrieved $event): void
    // {
    //     Log::info('User retrieved from listener: ' . $event->user->name);
    // }
}
