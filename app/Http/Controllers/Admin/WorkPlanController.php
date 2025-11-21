<?php

namespace App\Http\Controllers\admin;

use Spatie\Permission\Traits\HasRoles;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Dependency;
use App\Models\User;
use App\Models\WorkPlan;
use Database\Seeders\WorkPlan as SeedersWorkPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\Rule;

class WorkPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AuthorizesRequests;
    use AuthorizesRequests;
    use HasRoles;

   


    public function index(Request $request)
    {
     
        // Base query with relationships
        $query = WorkPlan::with(['user', 'dependency'])
            ->withCount([
        // Total de actividades en estados específicos (FINISHED, DELAYED, UNDER_REVIEW)
        'activities as filtered_activities_count' => function ($q) {
            $q->whereIn('status', ['FINISHED', 'DELAYED', 'UNDER_REVIEW','APPROVED']);
        },
        // Solo actividades APPROVED (dentro de las filtradas)
        'activities as approved_count' => function ($q) {
            $q->where('status', 'APPROVED');
        }
        ])
            ->when($request->filled('dependency'), function ($q) use ($request) {
                return $q->where('dependency_id', $request->dependency);
            })
            ->when($request->filled('quarter'), function ($q) use ($request) {
                return $q->where('quarter', $request->quarter);
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                return $q->where('status', $request->status);
            })
            ->when($request->filled('year'), function ($q) use ($request) {
                return $q->where('year', $request->year);
            });

        // Filtro por usuario si no tiene permiso para ver todos
        if (!$request->user()->can('view all work_plans')) {
            $query->where('created_by', $request->user()->id);
        }

        // Ordenamiento
        if ($request->has('sort')) {
            $direction = $request->direction == 'desc' ? 'desc' : 'asc';
            $query->orderBy($request->sort, $direction);
        } else {
            $query->latest(); // Orden por defecto
        }

        $workplans = $query->paginate(10);

        // Datos para los filtros
       // $dependencies = Dependency::orderBy('name')->get();
        $years = WorkPlan::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');

         $dependencies = Dependency::all();

    

        return view('admin.workplans.index', compact('workplans', 'dependencies', 'years'));
    }


    public function timeline(WorkPlan $workplan)
    {
        $activities = Activity::all();

        // Obtener actividades del plan de trabajo
        $activities = $workplan->activities()
            ->whereIn('status', ['UNDER_REVIEW', 'APPROVED'])
            ->whereNotNull('start_date')
            ->orderBy('start_date')
            ->get();

        $pendingCount = $workplan->activities()
            ->where('status', 'APPROVED')
            ->count();

        $inProgressCount = $workplan->activities()
            ->where('status', 'UNDER_REVIEW')
            ->count();

        // Calcular fechas mínima y máxima
        $minDate = $activities->min('start_date') ?? now();
        $maxDate = $activities->max('estimated_date') ?? $minDate->copy()->addMonths(3);
        $totalDays = $minDate->diffInDays($maxDate) + 1; // +1 para incluir el último día
        return view('admin.timeline.show', compact('workplan', 'activities', 'minDate', 'maxDate', 'totalDays', 'pendingCount', 'inProgressCount'));
    }

       

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dependencies = Dependency::orderBy('name')->get();

        return view('admin.workplans.create', compact('dependencies'));
    }
    

    /**
     * Store a newly created resource in storage.
     */

    protected function getCurrentQuarter(): int
    {
        return (int) ceil(date('n') / 3);
    }

    public function store(Request $request)
    {
     $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'dependency_id' => 'required|exists:dependencies,id',
        'year' => 'sometimes|integer|min:2020|max:2030',
        'quarter' => ['required', Rule::in(['I', 'II', 'III', 'IV'])]
    ]);

    WorkPlan::create([
        'year' => $validated['year'] ?? date('Y'),
        'quarter' => $validated['quarter'],
        'status' => 'process',
        'is_finished' => false,
        'created_by' => $validated['user_id'],
        'dependency_id' => $validated['dependency_id'],
        'reviewed_by' => null,
    ]);

    return redirect()->back()
        ->with('success', 'Plan de trabajo creado exitosamente');
}

    // app/Http/Controllers/WorkPlanController.php
    public function toggleStatus(Request $request, User $user)
    {
        $request->validate([
            'activate' => 'required|boolean'
        ]);

        $workplan = $user->workPlans()->latest()->firstOrFail();

        $workplan->update([
            'status' => $request->activate ? 'process' : 'finished',
            'is_finished' => !$request->activate
        ]);

        return response()->json([
            'success' => true,
            'new_status' => $workplan->status
        ]);
    }
    
     
    /**
     * Display the specified resource.
     */
    public function show(WorkPlan $workPlan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkPlan $workplan)
    {
        $workplan->load([
            'user',
            'dependency',
            'activities'
        ]);
        $workPlan = WorkPlan::with('activities')
            ->withCount('activities');
        return view('admin.workplans.edit', compact('workplan', 'workPlan'));

    }




    public function editByStatus(WorkPlan $workplan, $status)
    {

        // Validar que el status sea correcto y convertir a minúsculas
        $status = strtolower($status);

        if (!in_array($status, ['draft', 'finished'])) {
            abort(404);
        }

        // Cargar relaciones base
        $workplan->load(['user', 'dependency']);

        // Si el status es 'finished', cargar actividades finished Y approved
        if ($status === 'finished') {
            $workplan->load([
                'activities' => function ($query) {
                    $query->whereIn('status', ['finished', 'approved'])
                        ->orderBy('created_at', 'desc');
                }
            ]);

            $activitiesCount = $workplan->activities()
                ->whereIn('status', ['finished', 'approved'])
                ->count();
        }
        // Para draft, mantener la lógica original
        else {
            $workplan->load([
                'activities' => function ($query) use ($status) {
                    $query->where('status', $status)
                        ->orderBy('created_at', 'desc');
                }
            ]);

            $activitiesCount = $workplan->activities()
                ->where('status', $status)
                ->count();
        }

        return view("admin.workplans.{$status}", [
            'workplan' => $workplan,
            'activitiesCount' => $activitiesCount,
            'currentWorkplanId' => $workplan->id
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkPlan $workPlan){

      
       // return redirect()->route('admin.workplans.edit', $workPlan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkPlan $workPlan)
    {
        //
    }


    public function markAsFinished(WorkPlan $workplan)
    {
        if ($workplan->status === 'process') {
        $workplan->update([
            'status' => 'finished',
            'is_finished' => true,
            'finished_at' => now()
        ]);
       } else {
        $workplan->update([
            'status' => 'process',
            'is_finished' => false,
            'finished_at' => null
        ]);
    }

       

        return redirect()->back()->with('success', 'Plan finalizado correctamente');
    }
}
