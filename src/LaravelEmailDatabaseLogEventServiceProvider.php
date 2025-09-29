<?php

namespace jeremykenedy\LaravelEmailDatabaseLog;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use jeremykenedy\LaravelEmailDatabaseLog\EmailLogger;
use jeremykenedy\LaravelEmailDatabaseLog\Listeners\MessageSendingListener;
use jeremykenedy\LaravelEmailDatabaseLog\Listeners\MessageSentListener;

class LaravelEmailDatabaseLogEventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        // MessageSending::class => [
        //     EmailLogger::class,
        // ],
        MessageSending::class => [
            MessageSendingListener::class,
        ],
        MessageSent::class => [
            MessageSentListener::class,
        ],
    ];
}
