<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckActivityNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
  protected $signature = 'activities:check-notifications';

    /**
     * The console command description.
     *
     * @var string
     */

    protected $description = 'Check for overdue or soon due UNDER_REVIEW activities';


    

    public function handle()
    {
        Log::info('[CMD] activities:check-notifications iniciado');
 
        $activities = Activity::with('workPlan.user')
            ->whereNotNull('estimated_date')
            ->where('status', 'UNDER_REVIEW')
            ->get();

        foreach ($activities as $activity) {
            //$daysDiff = now()->diffInDays($activity->estimated_date, false);
            $daysDiff = now()->startOfDay()->diffInDays($activity->estimated_date->startOfDay(), false);
            
            if ($daysDiff < 0) {
                Log::info('[CMD] activities:check-notifications iniciado');
                $this->createNotification(
                    $activity,
                    'overdue',
                    "La actividad '{$activity->task}' ha vencido desde el {$activity->estimated_date->format('d/m/Y')}"
                );
                notify()->warning('Advertencia: tienes actividades incumplidas');
            }
                   // Actividad vence HOY ($daysDiff == 0)
            elseif ($daysDiff == 0) {
                Log::info('[CMD] activities:check-notifications iniciado');
                $this->createNotification(
                  $activity,
                 'due_today',
             "La actividad '{$activity->task}' VENCE HOY ({$activity->estimated_date->format('d/m/Y')})"
              
            );
               notify()->info('Advertencia: tienes actividades que vencen hoy');
            } elseif ($daysDiff <= 3) {
                Log::info('[CMD] activities:check-notifications iniciado');
                $this->createNotification(
                    $activity,
                    'due_soon',
                    " La actividad '{$activity->task}' vence en {$daysDiff} días ({$activity->estimated_date->format('d/m/Y')})"
                );
                notify()->info('Advertencia: tienes que vencen pronto');
            }
        }

        $this->info('Verificación completada. '.$activities->count().' actividades procesadas.');
    }

    private function createNotification($activity, $type, $message)
    {


        if (!$activity->workPlan || !$activity->workPlan->user) {
            Log::error('Relación faltante', ['activity' => $activity->id]);
            return;
        }

        // Verifica si ya existe una notificación similar (leída o no) en las últimas 24 horas
        $exists = Notification::where([
            'activity_id' => $activity->id,
            'user_id' => $activity->workPlan->user->id,
            'type' => $type,
        ])->where('created_at', '>', now()->subDay())
            ->exists();

        if (!$exists) {
            Notification::create([
                'activity_id' => $activity->id,
                'user_id' => $activity->workPlan->user->id,
                'type' => $type,
                'message' => $message,
                'read' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }


    }
}

