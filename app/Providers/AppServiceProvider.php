<?php

namespace App\Providers;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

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
        Vite::macro('image', function (string $asset): string {
            return Vite::asset("resources/images/{$asset}");
        });

        Vite::macro('media', function (string $asset): string {
            return Vite::asset("resources/media/{$asset}");
        });

        Vite::macro('blinkie', function (string $asset): string {
            return Vite::asset("resources/images/blinkies/{$asset}");
        });

        Vite::macro('button', function (string $asset): string {
            return Vite::asset("resources/images/buttons/{$asset}");
        });

        Vite::macro('music', function (string $asset): string {
            return Vite::asset("resources/images/music/{$asset}");
        });

        Vite::macro('photo', function (string $asset): string {
            return Vite::asset("resources/images/photography/{$asset}");
        });

        Vite::macro('poster', function (string $asset): string {
            return Vite::asset("resources/images/posters/{$asset}");
        });

        Vite::macro('stamp', function (string $asset): string {
            return Vite::asset("resources/images/stamps/{$asset}");
        });

        Relation::morphMap([
            'site' => Site::class,
            'user' => User::class,
        ]);

        Storage::disk('local')->makeDirectory('stories');

        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }
    }
}
