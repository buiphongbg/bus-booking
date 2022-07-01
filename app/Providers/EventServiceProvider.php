<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\BookingAdded;
use App\Listeners\BookingAddedListener;
use App\Events\BookingCancelled;
use App\Listeners\BookingCancelledListener;
use App\Events\BookingConfirmed;
use App\Listeners\BookingConfirmedListener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        BookingAdded::class => [
            BookingAddedListener::class
        ],
        BookingCancelled::class => [
            BookingCancelledListener::class
        ],
        BookingConfirmed::class => [
            BookingConfirmedListener::class
        ]
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
