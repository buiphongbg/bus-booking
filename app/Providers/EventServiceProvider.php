<?php

namespace App\Providers;

use App\Events\BookingCancelled;
use App\Events\BookingUpdated;
use App\Events\BusFinished;
use App\Events\BusStarted;
use App\Events\HolidayDeleted;
use App\Events\HolidayUpdated;
use App\Events\LocationUpdated;
use App\Events\RouteUpdated;
use App\Listeners\BookingCancelledListener;
use App\Listeners\BookingUpdatedListener;
use App\Listeners\BusFinishedListener;
use App\Listeners\BusStartedListener;
use App\Listeners\HolidayDeletedListener;
use App\Listeners\HolidayUpdatedListener;
use App\Listeners\LocationUpdatedListener;
use App\Listeners\RouteUpdatedListener;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        BusStarted::class => [
            BusStartedListener::class
        ],
        BusFinished::class => [
            BusFinishedListener::class
        ],
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        BookingCancelled::class => [
            BookingCancelledListener::class
        ],
        BookingUpdated::class => [
            BookingUpdatedListener::class
        ],
        HolidayDeleted::class => [
            HolidayDeletedListener::class
        ],
        HolidayUpdated::class => [
            HolidayUpdatedListener::class
        ],
        LocationUpdated::class => [
            LocationUpdatedListener::class
        ],
        RouteUpdated::class => [
            RouteUpdatedListener::class
        ],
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
