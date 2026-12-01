<?php

declare(strict_types=1);

namespace App\Providers;

use App\Data\ExtendedFrontmatterData;
use Illuminate\Support\ServiceProvider;
use Prezet\Prezet\Data\FrontmatterData;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            FrontmatterData::class,
            ExtendedFrontmatterData::class
        );
    }
}
