<?php

declare(strict_types=1);

namespace URLCV\StartupPitchRoulette\Laravel;

use Illuminate\Support\ServiceProvider;

class StartupPitchRouletteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'startup-pitch-roulette');
    }
}
