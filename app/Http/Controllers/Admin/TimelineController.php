<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;

use App\Models\WorkPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimelineController extends Controller
{
    public function index(Request $request)
    {

        $currentYear = now()->year;
        $currentMonth = now()->month;

        $selectedYear = $request->input('year', $currentYear);
        $selectedMonth = $request->input('month', $currentMonth);

        // 1. Paginar los meses con actividades (considerando rangos de fechas)
        $paginatedMonths = DB::table('activities')
            ->select(
                DB::raw('YEAR(months.month_date) as year'),
                DB::raw('MONTH(months.month_date) as month'),
                DB::raw('COUNT(DISTINCT activities.id) as activity_count'),
                DB::raw('SUM(CASE WHEN activities.status = "APPROVED" THEN 1 ELSE 0 END) as approved_count'),
              
                )
            ->crossJoin(DB::raw('(
            SELECT DISTINCT DATE_FORMAT(
                DATE_ADD(start_date, INTERVAL n MONTH), "%Y-%m-01"
            ) as month_date
            FROM activities
            JOIN (
                SELECT a.N + b.N*10 + c.N*100 AS N
                FROM 
                    (SELECT 0 AS N UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a,
                    (SELECT 0 AS N UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) b,
                    (SELECT 0 AS N UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) c
                ORDER BY N
            ) numbers
            WHERE DATE_ADD(start_date, INTERVAL n MONTH) <= estimated_date
            AND n <= TIMESTAMPDIFF(MONTH, start_date, estimated_date)
        ) months'))
            ->whereRaw('activities.start_date <= LAST_DAY(months.month_date)')
            ->whereRaw('activities.estimated_date >= months.month_date')
            ->whereIn('activities.status', ['UNDER_REVIEW', 'APPROVED', 'FINISHED'])
            ->when($request->year, function ($query, $year) {
                return $query->whereYear('months.month_date', $year);
            })
            ->when($request->month, function ($query, $month) {
                return $query->whereMonth('months.month_date', $month);
            })
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'asc')
            ->paginate(1, ['*'], 'months_page');

        // 2. Obtener actividades para los meses paginados (considerando rangos)
        $activities = Activity::whereIn('status', ['UNDER_REVIEW', 'FINISHED', 'APPROVED'])
            ->whereNotNull('start_date')
            ->whereNotNull('estimated_date')
            ->where(function ($query) use ($paginatedMonths) {
                foreach ($paginatedMonths as $month) {
                    $query->orWhere(function ($q) use ($month) {
                        $q->whereYear('start_date', '<=', $month->year)
                            ->whereMonth('start_date', '<=', $month->month)
                            ->whereYear('estimated_date', '>=', $month->year)
                            ->whereMonth('estimated_date', '>=', $month->month);
                    });
                }
            })
            ->orderBy('estimated_date', 'asc')
            ->get();

        // 3. Agrupar actividades por mes (considerando duración)
        $groupedActivities = [];
        foreach ($activities as $activity) {
            $start = $activity->start_date->startOfMonth();
            $end = $activity->estimated_date->startOfMonth();

            while ($start <= $end) {
                $year = $start->format('Y');
                $month = $start->format('m');

                if (!isset($groupedActivities[$year][$month])) {
                    $groupedActivities[$year][$month] = [];
                }

                $groupedActivities[$year][$month][] = $activity;
                $start->addMonth();
            }
        }

        // Resto del código permanece igual...
        $availableYears = DB::table('activities')
            ->select(DB::raw('DISTINCT YEAR(start_date) as year'))
            ->whereIn('status', ['UNDER_REVIEW', 'APPROVED', 'FINISHED'])
            ->whereNotNull('start_date')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        return view('admin.timeline.index', [
            'groupedActivities' => $groupedActivities,
            'paginatedMonths' => $paginatedMonths,
            'availableYears' => $availableYears,
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'currentMonth' => $currentMonth,
            'currentYear' => $currentYear,
        ]);
    }
           
         
         /**
         * Display a listing of the resource.
         */
   /* public function index(Request $request)
    {    

        $currentYear = now()->year;
        $currentMonth = now()->month;

        // Usar mes actual SOLO si no hay filtros aplicados
        $selectedYear = $request->input('year', $currentYear);
        $selectedMonth = $request->input('month', $currentMonth);

        // 1. Paginar los meses con actividades
        $paginatedMonths = DB::table('activities')
            ->select(
                DB::raw('YEAR(start_date) as year'),
                DB::raw('MONTH(start_date) as month'),
                DB::raw('COUNT(*) as activity_count'),
                DB::raw('SUM(CASE WHEN status = "APPROVED" THEN 1 ELSE 0 END) as approved_count'),
                //DB::raw('SUM(CASE WHEN status IN ("APPROVED", "FINISHED") THEN 1 ELSE 0 END) as approved_or_finished_count')
            )
            ->whereIn('status', ['UNDER_REVIEW', 'APPROVED', 'FINISHED'])
            ->whereNotNull('start_date')
            ->when($request->year, function ($query, $year) {
                return $query->whereYear('start_date', $year);
            })
            ->when($request->month, function ($query, $month) {
                return $query->whereMonth('start_date', $month);
            })
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'asc')
            ->paginate(1, ['*'], 'months_page');

        // 2. Obtener TODAS las actividades para los meses paginados
        $activities = Activity::whereIn('status', ['UNDER_REVIEW', 'FINISHED', 'APPROVED'])
            ->whereNotNull('start_date')
            ->where(function ($query) use ($paginatedMonths) {
                foreach ($paginatedMonths as $month) {
                    $query->orWhere([
                        [DB::raw('YEAR(start_date)'), '=', $month->year],
                        [DB::raw('MONTH(start_date)'), '=', $month->month]
                    ]);
                }
            })
            ->orderBy('estimated_date', 'asc')
            ->get();



        // 3. Agrupar actividades manualmente
        $groupedActivities = [];
        foreach ($activities as $activity) {
            $year = $activity->start_date->format('Y');
            $month = $activity->start_date->format('m');

            if (!isset($groupedActivities[$year])) {
                $groupedActivities[$year] = [];
            }

            $groupedActivities[$year][$month][] = $activity;
        }
        // Aplicar filtro por usuario si no tiene permiso


        // 4. Obtener años disponibles para el filtro
        $availableYears = DB::table('activities')
            ->select(DB::raw('DISTINCT YEAR(start_date) as year'))
            ->whereIn('status', ['UNDER_REVIEW', 'APPROVED', 'FINISHED'])
            ->whereNotNull('start_date')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

     
        // Obtener el mes actual en los resultados paginados
        $currentMonthData = $paginatedMonths->firstWhere('month', $currentMonth);

        return view('admin.timeline.index', [
            'groupedActivities' => $groupedActivities,
            'paginatedMonths' => $paginatedMonths,
            'availableYears' => $availableYears,
            'selectedYear' => $request->year, // Añade esto
            'selectedMonth' => $request->month, // Añade esto para el filtro de mes
            'currentMonth' => $currentMonth,
            'currentYear' => $currentYear,
        ]);
      }
  
     private function getAvailableYears()
    {
        return DB::table('activities')
            ->select(DB::raw('DISTINCT YEAR(start_date) as year'))
            ->whereIn('status', ['UNDER_REVIEW', 'APPROVED', 'FINISHED'])
            ->whereNotNull('start_date')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
    }

         */

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkPlan $workPlan)
    {
        
    }
}
