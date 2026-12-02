<?php

declare(strict_types=1);

namespace App\Providers;

#region USE

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Narsil\Base\Enums\LocaleEnum;
use Narsil\Base\Narsil;
use Narsil\Cms\Form\ServiceProvider as CmsFormServiceProvider;
use Narsil\Cms\ServiceProvider as CmsServiceProvider;
use Narsil\Pim\ServiceProvider as PimServiceProvider;

#endregion

final class AppServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        if ($this->app->environment('local'))
        {
            Gate::before(function (): bool
            {
                return true;
            });
        }
    }

    /**
     * {@inheritDoc}
     */
    public function register(): void
    {
        $narsil = $this->app->make(Narsil::class);

        $narsil
            ->locales(LocaleEnum::values())
            ->plugins([
                CmsServiceProvider::class,
                CmsFormServiceProvider::class,
                PimServiceProvider::class,
            ]);
    }

    #endregion
}
