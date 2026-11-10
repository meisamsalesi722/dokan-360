<?php

namespace App\Console\Commands;

use App\Models\Notify\Email;
use App\Jobs\SendMailToUsers;
use Illuminate\Console\Command;

class AutoEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auto:sendEmail';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $emailsToSend = Email::where('status', 1)
            ->whereNull('sent_at')
            ->where('published_at', '<=', now())
            ->get();

        foreach ($emailsToSend as $emailToSend) {
            SendMailToUsers::dispatch($emailToSend);
            $emailToSend->update(['sent_at' => now()]);
        }
    }
}
