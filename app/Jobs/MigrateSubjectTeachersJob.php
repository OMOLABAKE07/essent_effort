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

class MigrateSubjectTeachersJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $oldSessionTermId;
    protected $newSessionTermId;
    protected $batchSize;

    public $uniqueFor = 3600; // Prevent duplicate jobs for 1 hour

    public function __construct(int $oldSessionTermId, int $newSessionTermId, int $batchSize = 1000)
    {
        $this->oldSessionTermId = $oldSessionTermId;
        $this->newSessionTermId = $newSessionTermId;
        $this->batchSize = $batchSize;
    }

    public function uniqueId()
    {
        return $this->oldSessionTermId . '-' . $this->newSessionTermId;
    }

    public function handle(): void
    {
        $migratedCount = 0;
        $skippedCount = 0;

        try {
            DB::table('subject_teachers')
                ->where('session_term_id', $this->oldSessionTermId)
                ->select('user_id', 'subject_id', 'programme_id', 'class_school_id')
                ->orderBy('user_id')
                ->chunk($this->batchSize, function ($subject_teachers) use (&$migratedCount, &$skippedCount) {
                    DB::beginTransaction();

                    try {
                        $insertData = [];
                        $userIds = collect($subject_teachers)->pluck('user_id')->toArray();
                        $existingUserIds = DB::table('subject_teachers')
                            ->whereIn('user_id', $userIds)
                            ->where('session_term_id', $this->newSessionTermId)
                            ->pluck('user_id')
                            ->toArray();

                        foreach ($subject_teachers as $subject_teacher) {
                            if (in_array($subject_teacher->user_id, $existingUserIds)) {
                                $skippedCount++;
                                // Log::debug("Skipped duplicate for user_id: {$subject_teacher->user_id}, session_term_id: {$this->newSessionTermId}");
                                continue;
                            }

                            $insertData[] = [
                                'user_id' => $subject_teacher->user_id,
                                'subject_id' => $subject_teacher->subject_id,
                                'programme_id' => $subject_teacher->programme_id,
                                'class_school_id' => $subject_teacher->class_school_id,
                                'session_term_id' => $this->newSessionTermId,
                                // Let database handle defaults for status, created_at, etc.
                            ];
                        }

                        if (!empty($insertData)) {
                            DB::table('subject_teachers')->insertOrIgnore($insertData);
                            $migratedCount += count($insertData);
                        }

                        DB::commit();
                    } catch (\Exception $e) {
                        DB::rollBack();
                        // Log::error("Chunk migration failed: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString());
                        throw $e;
                    }
                });

            // Log::info("Migration completed: $migratedCount subject teachers migrated, $skippedCount duplicates skipped.");
        } catch (\Exception $e) {
            // Log::error("Migration job failed: " . $e->getMessage() . " | Trace: " . $e->getTraceAsString());
            throw $e;
        }
    }
}
