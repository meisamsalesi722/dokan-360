<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Notify\Email;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Http\Services\Message\MessageService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use App\Http\Services\Message\Email\EmailService;

class SendMailToUsers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $email;
    public $timeout = 600; // زمان بر حسب ثانیه (اینجا ۵ دقیقه)
    public function __construct(Email $email)
    {
        $this->email = $email;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $details = [
            'title' => $this->email->subject,
            'body' => $this->email->body,
        ];
        $filePath = $this->email->files()->pluck('file_path')->all();

        User::whereNotNull('email')
            ->select('id', 'email')
            ->chunkById(200, function ($users) use ($details, $filePath) {
                foreach ($users as $user) {
                    $emailService = new EmailService();
                    $emailService->setDetails($details);
                    $emailService->setFrom('noreply@example.com', 'example');
                    $emailService->setSubject($this->email->subject);
                    $emailService->setTo($user->email);
                    $emailService->setEmailFiles($filePath);

                    (new MessageService($emailService))->send();
                }
            });
    }
}
