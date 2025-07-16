<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateStudentNumber implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // ✅ These go first, without any docblock
    protected $user_id;
    protected $organization_id;
    protected $skill_area;
    protected $skill_qualification;

    /**
     * Create a new job instance.
     */
    public function __construct($user_id, $organization_id, $skill_area, $skill_qualification)
    {

        $this->user_id = $user_id;
        $this->organization_id = $organization_id;
        $this->skill_area = $skill_area;
        $this->skill_qualification = $skill_qualification;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        ogsqStdNumber(
            $this->user_id,
            $this->organization_id,
            $this->skill_area,
            $this->skill_qualification
        );
    }
}
