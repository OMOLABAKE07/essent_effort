<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MigrateStudentsJob implements ShouldQueue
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
     */
    public function handle(): void
    {
        $batchSize = 1000;
        $migratedCount = 0;
        $skippedCount = 0;

        try {
            DB::table('registrations')
                ->where('session_term_id', $this->oldSessionTermId)
                ->select('user_id', 'school_id', 'class_school_id')
                ->orderBy('user_id')
                ->chunk($batchSize, function ($students) use (&$migratedCount, &$skippedCount) {
                    // Start a transaction for each chunk
                    DB::beginTransaction();

                    try {
                        $insertData = [];

                        foreach ($students as $student) {
                            // Check for duplicates
                            $exists = DB::table('registrations')
                                ->where('user_id', $student->user_id)
                                ->where('session_term_id', $this->newSessionTermId)
                                ->exists();
                            Log::info("Duplicate check for user_id {$student->user_id}: " . ($exists ? 'Found' : 'Not found'));

                            if ($exists) {
                                Log::warning("Skipping duplicate registration for user_id: {$student->user_id}");
                                $skippedCount++;
                                continue;
                            }

                            $insertData[] = [
                                'user_id' => $student->user_id,
                                'school_id' => $student->school_id,
                                'class_school_id' => $student->class_school_id,
                                'session_term_id' => $this->newSessionTermId,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'is_calculated' => 'no',
                            ];
                        }

                        if (!empty($insertData)) {
                            Log::info('Inserting batch of ' . count($insertData) . ' records', $insertData[0]);
                            DB::table('registrations')->insertOrIgnore($insertData);
                            $migratedCount += count($insertData);
                            Log::info("Migrated batch of " . count($insertData) . " students.");
                        }

                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        Log::error("Chunk migration failed: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString());
                        throw $e; // Re-throw to trigger job retry or failure
                    }
                });

            // Log completion
            Log::info("Migration completed: $migratedCount students migrated, $skippedCount duplicates skipped.");

            // Optional: Notify user or store result
            // Example: Store result in a migrations_log table
            DB::table('migrations_log')->insert([
                'old_session_term_id' => $this->oldSessionTermId,
                'new_session_term_id' => $this->newSessionTermId,
                'migrated_count' => $migratedCount,
                'skipped_count' => $skippedCount,
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error("Migration job failed: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString());

            // Optional: Log failure in migrations_log
            DB::table('migrations_log')->insert([
                'old_session_term_id' => $this->oldSessionTermId,
                'new_session_term_id' => $this->newSessionTermId,
                'migrated_count' => $migratedCount,
                'skipped_count' => $skippedCount,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            throw $e; // Re-throw to allow Laravel to handle retries or mark as failed
        }
    }
}
