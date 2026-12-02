<?php

namespace App\Listeners;

use App\Events\NewAlbumCreated;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class NotifyAdminNewAlbum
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
    public function handle(NewAlbumCreated $event): void
    {
        $admin = User::first();
        Mail::to($admin->email)->send(new \App\Mail\NotifyAdminNewAlbum($admin, $event->album));
    }
}
