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
                $users = User::whereNotNull('email')->get();
                foreach($users as $user){
            $emailService = new EmailService();     
            $details = [
                'title' => $this->email->subject,
                'body' => $this->email->body
            ];
            $files = $this->email->files;
            $filePath = [];
            foreach ($files as $file) {
                array_push($filePath , $file->file_path);
            }
            $emailService->setDetails($details);
            $emailService->setFrom('noreply@example.com' , 'example');
            $emailService->setSubject($this->email->subject);
            $emailService->setTo($user->email);
            $emailService->setEmailFiles($filePath);

            $messageService = new MessageService($emailService);
            
            $messageService->send(); 
        }
    }
}
