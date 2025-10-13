<?php

namespace App\Console\Commands;

use App\Models\Notify\SMS;
use App\Jobs\SendSMSToUsers;
use App\Jobs\SendMailToUsers;
use Illuminate\Console\Command;

class AutoSMS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auto:sendSms';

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
       $smsToSend = SMS::where('published_at' , now())->get();
            foreach ($smsToSend as $singleSMSToSend) {
                SendSMSToUsers::dispatch($singleSMSToSend);
            }
    }
}
