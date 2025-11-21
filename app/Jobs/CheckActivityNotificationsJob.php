<?php

namespace App\Jobs;

use App\Models\Activity;
use App\Models\Notification;
use Illuminate\Container\Attributes\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckActivityNotificationsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $activities = Activity::with('workPlan.user')
            ->whereNotNull('estimated_date')
            ->where('status', 'UNDER_REVIEW')
            ->get();

        foreach ($activities as $activity) {
            //$daysDiff = now()->diffInDays($activity->estimated_date, false);
            $daysDiff = now()->startOfDay()->diffInDays($activity->estimated_date->startOfDay(), false);

            if ($daysDiff < 0) {
                $this->createNotification(
                    $activity,
                    'overdue',
                    "⚠️ La actividad '{$activity->name}' ha vencido desde el {$activity->estimated_date->format('d/m/Y')}"
                );
            }
            // Actividad vence HOY ($daysDiff == 0)
            elseif ($daysDiff == 1) {
                $this->createNotification(
                    $activity,
                    'due_today',
                    "⚠️🚨 La actividad '{$activity->name}' VENCE HOY ({$activity->estimated_date->format('d/m/Y')})"
                );
            } elseif ($daysDiff <= 3) {
                $this->createNotification(
                    $activity,
                    'due_soon',
                    "⏳ La actividad '{$activity->name}' vence en {$daysDiff} días ({$activity->estimated_date->format('d/m/Y')})"
                );
            }
        }

       // $this->info('Verificación completada. ' . $activities->count() . ' actividades procesadas.');
    }


    private function createNotification($activity, $type, $message)
    {


        // Verifica todas las relaciones necesarias
     
    }
    
}
