<?php

namespace jeremykenedy\LaravelEmailDatabaseLog\Listeners;

use jeremykenedy\LaravelEmailDatabaseLog\EmailLogger;

use Carbon\Carbon;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;


/**
 * E-mail message has been sent; log if appropriate.
 */
class MessageSentListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }


    /**
     * Handle the actual event.
     *
     * @param  MessageSent  $event
     * @return void
     */
    public function handle(MessageSent $event): void
    {
        (new EmailLogger())->handleMessageSentEvent($event);
    }

}
