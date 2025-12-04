<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ExportTeacherSchoolAdminDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 600;
    public $tries = 1;

    protected $jobId;

    /**
     * Create a new job instance.
     */
    public function __construct($jobId)
    {
        $this->jobId = $jobId;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            // Update status to processing
            Cache::put("export_job_{$this->jobId}_status", 'processing', 3600);

            // Get all teachers where is_school_admin = 'yes' AND NOT migrated
            $teachers = DB::table('teachers as t')
                ->join('schools as s', 't.school_id', '=', 's.id')
                ->select(
                    't.user_id as teacher_id',
                    't.user_id',
                    't.school_id as old_school_id',
                    's.school_code'
                )
                ->where('t.is_school_admin', 'yes')
                ->get()
                ->toArray();

            $count = count($teachers);
            // Store the results in cache for 1 hour
            Cache::put("export_job_{$this->jobId}_data", [
                'status' => true,
                'data' => $teachers,
                'count' => $count,
                'message' => 'Teacher school admin data exported successfully'
            ], 3600);

            // Update status to completed
            Cache::put("export_job_{$this->jobId}_status", 'completed', 3600);

        } catch (\Throwable $th) {
            Log::error("ExportTeacherSchoolAdminDataJob failed - ID: {$this->jobId}");
            Log::error("Error: " . $th->getMessage());

            // Store error in cache
            Cache::put("export_job_{$this->jobId}_data", [
                'status' => false,
                'error' => $th->getMessage()
            ], 3600);

            // Update status to failed
            Cache::put("export_job_{$this->jobId}_status", 'failed', 3600);

            throw $th;
        }
    }
}
