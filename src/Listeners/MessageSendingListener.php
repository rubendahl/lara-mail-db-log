<?php

namespace jeremykenedy\LaravelEmailDatabaseLog\Listeners;

use jeremykenedy\LaravelEmailDatabaseLog\EmailLogger;

use Carbon\Carbon;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;


/**
 * E-mail message is about to be sent; log if appropriate.
 */
class MessageSendingListener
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
     * @param  MessageSending  $event
     * @return void
     */
    public function handle(MessageSending $event): void
    {
        (new EmailLogger())->handleMessageSendingEvent($event);
    }

}
