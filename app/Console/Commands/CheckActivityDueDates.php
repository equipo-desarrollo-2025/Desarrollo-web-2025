<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\Notification;
use Illuminate\Console\Command;

class CheckActivityDueDates extends Command
{
    protected $signature = 'app:check-activity-due-dates';
    protected $description = 'Verifica actividades vencidas o por vencer';
    
   
    public function handle()
{
        $activities = Activity::with('workPlan.user')
        ->whereNotNull('estimated_date')
        ->where('status', 'UNDER_REVIEW') // Solo actividades en revisión
        ->get();

    foreach ($activities as $activity) {
            $daysDiff = now()->startOfDay()->diffInDays($activity->estimated_date->startOfDay(), false);
         // false para obtener diferencia con signo
        
        // Actividad vencida
        if ($daysDiff < 0) {
            $this->createNotification(
                $activity,
                'overdue',
                "⚠️ La actividad '{$activity->name}' ha vencido desde el {$activity->estimated_date->format('d/m/Y')}"
            );
              // Actividad vence HOY ($daysDiff == 0)
      }
         elseif ($daysDiff == 0) {
        $this->createNotification(
            $activity,
            'due_today',
            "⚠️🚨 La actividad '{$activity->name}' VENCE HOY ({$activity->estimated_date->format('d/m/Y')})"
                );
        }  
        // Actividad por vencer (3 días o menos)
        elseif ($daysDiff <= 3  ) {
        
            $this->createNotification(
                $activity,
                'due_soon',
                "⏳ La actividad '{$activity->name}' vence en {$daysDiff} días ({$activity->estimated_date->format('d/m/Y')})"
            );

        }   
      
    }


        function createNotification($activity, $type, $message)
        {
            Notification::firstOrCreate([
           
                'type' => $type,
                'read' => false
            ], [
                'user_id' => $activity->workPlan->user_id,
                'message' => $message,
                'created_at' => now(),
                'updated_at' => now()
            ]);
 
               }
       }
}
