<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Dependency;
use App\Models\User;
use App\Models\WorkPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityStatisticsController extends Controller
{
    public function index(Request $request)
    {


        // Obtener parámetros de filtro
        $filters = [
            'dependency' => $request->input('dependency'),
            'user' => $request->input('user'),
            'month' => $request->input('month'),
            'year' => $request->input('year', date('Y'))
        ];

     
        

       
        // Consulta base para estadísticas usando la relación directa
        $query = Activity::query();

        // Filtro por usuario si no tiene permiso para ver todas
        if (!$request->user()->can('view all activities')) {
            $query->whereHas('workPlan', function ($q) use ($request) {
                $q->where('created_by', $request->user()->id);
            });
        }


        // Aplicar filtros
        if ($filters['dependency']) {
            $query->whereHas('workPlan.dependency', function ($q) use ($filters) {
                $q->where('id', $filters['dependency']);
            });
        }

        if ($filters['user']) {
            $query->whereHas('workPlan', function ($q) use ($filters) {
                $q->where('created_by', $filters['user']);
            });
        }


        if ($filters['month']) {
            $query->whereMonth('created_at', $filters['month']);
        }

        if ($filters['year']) {
            $query->whereYear('created_at', $filters['year']);
        }

        // Estadísticas generales
        $totalActivities = (clone $query)->where('status', '!=', 'DRAFT')->count();

        $completedActivities = (clone $query)
            ->where(function ($q) {
                    $q->where('status', 'FINISHED') 
                        ->orWhere('status', 'APPROVED');
        })->count();

        $inProgressActivities = (clone $query)
            ->where('status', 'UNDER_REVIEW')
            ->whereDate('estimated_date', '>', now()) // Solo fechas futuras o igual a hoy
            ->count();// Fecha estimada pasada
            
        $overdueActivities = (clone $query)
            ->where(function ($q) {
                $q ->where('status', 'UNDER_REVIEW')           
            // No completadas
            ->whereDate('estimated_date', '<', now()); }) // Fecha estimada pasada
            ->count();

        // Porcentajes
        $completedPercentage = $totalActivities > 0 ? ($completedActivities / $totalActivities) * 100 : 0;
        $inProgressPercentage = $totalActivities > 0 ? ($inProgressActivities / $totalActivities) * 100 : 0;
        $overduePercentage = $totalActivities > 0 ? ($overdueActivities / $totalActivities) * 100 : 0;

        // Actividades por dependencia (usando la nueva relación)
      $activitiesByDependency = Dependency::withCount([
        'activities as total_activities' => function ($q) {
            $q->where('activities.status', '!=', 'DRAFT'); // Excluye DRAFT
        },
        'activities as completed_activities' => function ($q) {
            $q->where('activities.status', 'APPROVED');
        },
         'activities as overdue_activities' => function ($q) {
            $q->where('activities.status', '!=', 'FINISHED')
              ->where('activities.status', '!=', 'DRAFT')
               ->where('activities.status', '!=', 'APPROVED')
              ->whereDate('activities.estimated_date', '<', now());
        },
        'activities as in_progress_activities' => function ($q) {
            $q->where('activities.status', 'UNDER_REVIEW');
        }
    ])
    ->when($filters['month'], function ($q, $month) {
        $q->whereHas('activities', function ($q) use ($month) {
            $q->whereMonth('activities.created_at', $month)
              ->where('activities.status', '!=', 'DRAFT'); // También excluye DRAFT en los filtros
        });
    })
    ->when($filters['year'], function ($q, $year) {
        $q->whereHas('activities', function ($q) use ($year) {
            $q->whereYear('activities.created_at', $year)
              ->where('activities.status', '!=', 'DRAFT'); // También excluye DRAFT en los filtros
        });
    })
    ->get()
    ->map(function ($dependency) {
        $dependency->completion_percentage = $dependency->total_activities > 0
            ? ($dependency->completed_activities / $dependency->total_activities) * 100
            : 0;
        return $dependency;
    });

        // Actividades por mes
        $monthlyActivities = Activity::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('MONTHNAME(created_at) as month_name'),
            DB::raw('COUNT(*) as count')
        )
            ->when($filters['year'], function ($q, $year) {
                $q->whereYear('created_at', $year);
            })
            ->groupBy('month', 'month_name')
            ->orderBy('month')
            ->get();

        // Datos para filtros
        $dependencies = Dependency::orderBy('name')->get();
        // En el controlador, reemplaza:
        $users = User::whereHas('createdActivities', function ($query) use ($filters) {
            if ($filters['year']) {
                $query->whereYear('activities.created_at', $filters['year']);
            }
            if ($filters['month']) {
                $query->whereMonth('activities.created_at', $filters['month']);
            }
            if ($filters['dependency']) {
                $query->whereHas('workPlan', function ($q) use ($filters) {
                    $q->where('dependency_id', $filters['dependency']);
                });
            }
        })
            ->orderBy('name')
            ->get(['id', 'name']);


        return view('admin.activities.statistics', compact(
            'totalActivities',
            'completedActivities',
            'inProgressActivities',
            'overdueActivities',
            'completedPercentage',
            'inProgressPercentage',
            'overduePercentage',
            'activitiesByDependency',
            'monthlyActivities',
            'dependencies',
            'users',
            'filters'
        ));
    }
}
