<?php

namespace App\Jobs;

use App\Mail\SendBroadSheetUnPublishNotification;
use App\Mail\SendResultEditNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ResultNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }
    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $recipients = [$this->data['spa_mail'], $this->data['hos_mail'], $this->data['zeo_mail']];
        Mail::to($recipients)
            ->bcc($this->data['edutams_mail'])
            ->send(new SendBroadSheetUnPublishNotification($this->data));
    }
}
