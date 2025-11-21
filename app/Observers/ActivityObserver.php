<?php

namespace App\Observers;


use App\Models\Activity;
use App\Models\Role;
use App\Models\User;
use App\Notifications\{
    ActivityFinishedNotification,
    ActivityUnderReviewNotification,
    ActivityApprovedNotification,
    OverdueActivityNotification
};
use Illuminate\Support\Facades\Log;

class ActivityObserver
{
    public function updated(Activity $activity)
    {

        if ($activity->isDirty('estimated_date') || $activity->isDirty('status')) {
            $daysDiff = now()->diffInDays($activity->estimated_date, false);

            if ($daysDiff < 0 && $activity->status === 'UNDER_REVIEW') {
                // Crear notificación vencida
            } elseif ($daysDiff <= 3 && $activity->status === 'UNDER_REVIEW') {
                // Crear notificación por vencer
            }
        }
    }


       

    

    

    /**
     * Handle the Activity "created" event.
     */
    
    public function created(Activity $activity)
    {

    }


    /* Handle the Activity "deleted" event.
         // Programar notificación para después de la fecha estimada
    $activity->notifyAt(
        new OverdueActivityNotification($activity),
        $activity->estimated_date->addDay()
     */
    public function deleted(Activity $activity): void
    {
        //
    }

    /**
     * Handle the Activity "restored" event.
     */
    public function restored(Activity $activity): void
    {
        //
    }

    /**
     * Handle the Activity "force deleted" event.
     */
    public function forceDeleted(Activity $activity): void
    {
        //
    }
}
