<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Carbon\CarbonImmutable;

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
        $latestMtime = null;
        $root = base_path();

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $mtime = $file->getMTime();
                if ($latestMtime === null || $mtime > $latestMtime) {
                    $latestMtime = $mtime;
                }
            }
        }

        $updatedAt = $latestMtime
            ? CarbonImmutable::createFromTimestamp($latestMtime)->timezone(config('app.timezone'))
            : null;
        View::share([
            'appVersion' => $updatedAt,
        ]);
    }
}
