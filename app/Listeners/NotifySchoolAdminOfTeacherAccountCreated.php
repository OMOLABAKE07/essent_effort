<?php

namespace App\Listeners;

use App\Events\TeacherAccountCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifySchoolAdminOfTeacherAccountCreated
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  TeacherAccountCreated  $event
     * @return void
     */
    public function handle(TeacherAccountCreated $event)
    {
        //
    }
}
