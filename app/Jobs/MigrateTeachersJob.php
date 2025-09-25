<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class MigrateTeachersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $oldSessionTermId;
    protected $newSessionTermId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $oldSessionTermId, int $newSessionTermId)
    {
        $this->oldSessionTermId = $oldSessionTermId;
        $this->newSessionTermId = $newSessionTermId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        $batchSize = 1000;
        $migratedCount = 0;
        $skippedCount = 0;

        try {
            DB::table('teacher_schools')
                ->where('session_term_id', $this->oldSessionTermId)
                ->select('user_id', 'school_id')
                ->orderBy('user_id')
                ->chunk($batchSize, function ($teachers) use (&$migratedCount, &$skippedCount) {
                    DB::beginTransaction();

                    try {
                        $insertData = [];

                        foreach ($teachers as $teacher) {
                            // Check for duplicates
                            $exists = DB::table('teacher_schools')
                                ->where('user_id', $teacher->user_id)
                                ->where('session_term_id', $this->newSessionTermId)
                                ->exists();
                            // Log::info("Duplicate check for user_id {$student->user_id}: " . ($exists ? 'Found' : 'Not found'));

                            if ($exists) {
                                // Log::warning("Skipping duplicate registration for user_id: {$student->user_id}");
                                $skippedCount++;
                                continue;
                            }

                            $insertData[] = [
                                'user_id' => $teacher->user_id,
                                'school_id' => $teacher->school_id,
                                'status' => 'active',
                                'session_term_id' => $this->newSessionTermId,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'is_updated' => 'no',
                            ];
                        }

                        if (!empty($insertData)) {
                            // Log::info('Inserting batch of ' . count($insertData) . ' records', $insertData[0]);
                            DB::table('teacher_schools')->insertOrIgnore($insertData);
                            $migratedCount += count($insertData);
                            // Log::info("Migrated batch of " . count($insertData) . " students.");
                        }

                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        // Log::error("Chunk migration failed: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString());
                        throw $e;
                    }
                });

            // Log::info("Migration completed: $migratedCount teachers migrated, $skippedCount duplicates skipped.");
        } catch (\Exception $e) {
            // Log::error("Migration job failed: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString());
            throw $e;
        }
    }
}
