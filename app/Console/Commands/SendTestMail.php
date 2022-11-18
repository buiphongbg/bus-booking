<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendTestMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:sent-test {email} {--content=test} {--title=booking-test-email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sent test email';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $email = $this->argument('email');
        $title = $this->option('title');
        $content = $this->option('content');
        Mail::html($content, function ($message) use ($email, $title) {
            $message->to($email)->subject($title);
        });
    }
}
