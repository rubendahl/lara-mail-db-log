<?php

namespace jeremykenedy\LaravelEmailDatabaseLog\Tests\Feature\Listeners;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;


use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;

// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Mail;
// use jeremykenedy\LaravelEmailDatabaseLog\Tests\Mail\TestMail;
// use jeremykenedy\LaravelEmailDatabaseLog\Tests\Mail\TestMailWithAttachment;
use jeremykenedy\LaravelEmailDatabaseLog\Tests\TestCase;
// use PHPUnit\Framework\Attributes\Test;
// use Symfony\Component\Mime\Encoder\Base64Encoder;

use jeremykenedy\LaravelEmailDatabaseLog\Listeners\MessageSendingListener;
use jeremykenedy\LaravelEmailDatabaseLog\Listeners\MessageSentListener;


class MessageListenersTest extends TestCase
{
    // use RefreshDatabase;

    #[Test]
    public function test_message_listeners()
    {
        Event::fake();

        Event::assertListening(
            'Illuminate\Mail\Events\MessageSending',
            'jeremykenedy\LaravelEmailDatabaseLog\Listeners\MessageSendingListener',
        );

        Event::assertListening(
            MessageSending::class,
            MessageSendingListener::class,
        );

        Event::assertListening(
            MessageSent::class,
            MessageSentListener::class,
        );

    }

}




// use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Foundation\Testing\WithFaker;
// use Illuminate\Support\Facades\Event;
// use Tests\TestCase;

// use App\Events\Pond\PollCompletedEvent;
// use App\Listeners\Pond\SendPollCompletedNotification;


// class SendPollCompletedNotificationTest extends TestCase
// {
//     /**
//      * Check that event is being listened to.
//      *
//      * @return void
//      */
//     public function test_is_attached_to_event()
//     {
//         Event::fake();

//         Event::assertListening(
//             'App\Events\Pond\PollCompletedEvent',
//             'App\Listeners\Pond\SendPollCompletedNotification',
//         );

//         Event::assertListening(
//             PollCompletedEvent::class,
//             SendPollCompletedNotification::class,
//         );
//     }
// }
