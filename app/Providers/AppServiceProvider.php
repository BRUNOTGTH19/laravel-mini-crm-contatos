<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Domain\Contacts\Events\ContactScoreProcessed;
use App\Infrastructure\Contacts\Listeners\LogContactScoreProcessed;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            \App\Domain\Contacts\Repositories\ContactRepositoryInterface::class,
            \App\Infrastructure\Contacts\Repositories\EloquentContactRepository::class
        );

        $this->app->singleton(
            \App\Domain\Contacts\Services\ScoreCalculator::class,
            function ($app) {
                $calculator = new \App\Domain\Contacts\Services\ScoreCalculator();
                $calculator->addStrategy(new \App\Domain\Contacts\Services\Strategies\CorporateEmailScore());
                $calculator->addStrategy(new \App\Domain\Contacts\Services\Strategies\BrazilianEmailScore());
                $calculator->addStrategy(new \App\Domain\Contacts\Services\Strategies\FullNameScore());
                $calculator->addStrategy(new \App\Domain\Contacts\Services\Strategies\PhoneRegionScore());
                return $calculator;
            }
        );
    }

    public function boot(): void
    {
         \App\Infrastructure\Contacts\Models\Contact::observe(
           \App\Infrastructure\Contacts\Observers\ContactObserver::class
        );

        Event::listen(
            ContactScoreProcessed::class,
            LogContactScoreProcessed::class
        );
    }
}
