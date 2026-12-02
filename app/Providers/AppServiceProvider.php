<?php

namespace App\Providers;

use App\Events\NewAlbumCreated;
use App\Listeners\NotifyAdminNewAlbum;
use App\Models\Album;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //l'id dell'utente loggato deve coincidere con l'utente dell'album
        Gate::define('manage-album', function(User $user, Album $album){
            return $user->id === $album->user_id;
        });

        //Event::listen(NewAlbumCreated::class, NotifyAdminNewAlbum::class);
        //laravel fa la discovery automaticamente, se lo ridichiaro duplica l'evento
    }
}
