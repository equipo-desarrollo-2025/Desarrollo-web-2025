<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use App\Models\WorkPlan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Activity::with(['workPlan.user']) // Eager load relationships
            ->whereIn('status', ['UNDER_REVIEW', 'FINISHED']);

        // Apply search filter if search term exists
        if ($search !== null) {
            $query->where(function ($q) use ($search) {
                $q->where('task', 'like', "%{$search}%")
                    ->orWhereHas('workPlan.user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by user if they don't have permission to view all activities
        if (!$request->user()->can('view all activities')) {
            $query->whereHas('workPlan', function ($q) use ($request) {
                $q->where('created_by', $request->user()->id);
            });
        }

        $activities = $query->orderBy('estimated_date', 'asc')
            ->paginate(12);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.activities_list', compact('activities'))->render()
            ]);
        }

        return view('dashboard', compact('activities'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activities = Activity::all();
        $roles = Role::all();
        return view('admin.workplas.edit', compact('roles', 'activities'));
     }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {


        $work_plan_id = WorkPlan::where('status', 'process')
            ->where('created_by', Auth::id())->value('id');
        if (!$work_plan_id) {
            return back()->with('error', 'No existe un plan de trabajo activo (con status "process")');
        }

        $validatedData = $request->validate([
            'task' => [
                'required',
                'string',
                'max:65535',
        
            ],
            'indicator' => 'nullable|string|max:65535',
            'goal' => 'nullable|string|max:65535',
            'articulation_type' => [
                'required',
                'in:pa_articulation,pmpa_articulation,pma_articulation,lc_articulation,other_articulation'
            ],
            'articulation_description' => 'required_if:articulation_type,other_articulation|nullable|string|max:65535',
            'stakeholders' => 'nullable|string|max:65535',
            'resources' => 'nullable|string|max:65535',
            'start_date' => 'nullable|date_format:Y-m-d',
            'estimated_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'sometimes|in:DRAFT,UNDER_REVIEW,APPROVED,REJECTED',
             ], [
            'task.unique' => 'Esta tarea ya existe en el sistema. Por favor, elige un nombre diferente.',
            // Otros mensajes personalizados si los necesitas
        ]);
        
      
        // Mapeo de la articulación
        $articulationMapping = [
            'pa_articulation' => ['pa_articulation' => true, 'pmpa_articulation' => false, 'pma_articulation' => false, 'lc_articulation' => false, 'other_articulation' => false],
            'pmpa_articulation' => ['pa_articulation' => false, 'pmpa_articulation' => true, 'pma_articulation' => false, 'lc_articulation' => false, 'other_articulation' => false],
            'pma_articulation' => ['pa_articulation' => false, 'pmpa_articulation' => false, 'pma_articulation' => true, 'lc_articulation' => false, 'other_articulation' => false],
            'lc_articulation' => ['pa_articulation' => false, 'pmpa_articulation' => false, 'pma_articulation' => false, 'lc_articulation' => true, 'other_articulation' => false],
            'other_articulation' => ['pa_articulation' => false, 'pmpa_articulation' => false, 'pma_articulation' => false, 'lc_articulation' => false, 'other_articulation' => true]
        ];

        $activityData = array_merge(
            $validatedData,
            $articulationMapping[$validatedData['articulation_type']],
            ['articulation_type' => null] // Eliminar el campo temporal
        );
        $activityData['work_plan_id'] = $work_plan_id;

        // Manejo del estado
        if ($request->has('submit')) {
            $activityData['status'] = 'UNDER_REVIEW';
            $activity =  Activity::create($activityData);

              if ($request->has('submit')) {
        $this->notifyManager($activity, 'UNDER_REVIEW');
         notify()->success('la actividad se ha enviado correctamente');
        
        return back();
    }
         
            
        } else {
            $activityData['status'] = 'DRAFT';

          Activity::create($activityData);
            notify()->info('la actividad se ha guardado en borradores correctamente');
        }

            return back();
        
        }






    public function show(Activity $activity)
    {   // Carga las relaciones necesarias
        $activity->load(['workPlan', 'workPlan.creator']);

        return view('admin.activities.show', compact('activity'));
    }

    /**
     * Display the specified resource.
     */
    public function uploadEvidence(Request $request, Activity $activity)
    {
        $request->validate([
            'evidences' => 'required|array',
            'evidences.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:6048'
        ]);

        $currentEvidences = $activity->evidences ?: [];

        foreach ($request->file('evidences') as $file) {
            $path = $file->store("evidences/activity_{$activity->id}", 'public');
              $file->store("evidences/activity_{$activity->id}", 'public');

            $currentEvidences[] = [
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'uploaded_at' => now()->toDateTimeString()
            ];
        }

        $activity->evidences = $currentEvidences;
        $activity->save();
        notify()->success('se subió correctamente!');
        return back()->with('success', 'Evidencias subidas correctamente.');
    }

    public function deleteEvidence(Activity $activity, $index)
    {
        try {
            $evidences = $activity->evidences ?? [];

            if (isset($evidences[$index])) {
                // Eliminar archivo físico
                Storage::disk('public')->delete($evidences[$index]['path']);

                // Eliminar del array
                array_splice($evidences, $index, 1);

                // Actualizar en BD
                $activity->update(['evidences' => $evidences]);
                notify()->info('Se eliminó!');
                return response()->json(['success' => true]);
            }
 notify()->info('Se eliminó!');

            return response()->json(['error' => 'Evidencia no encontrada'], 404);
        } catch (\Exception $e) {
             notify()->info('Se eliminó!');
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Activity $activity)
    {
        return view('admin.activities.edit', compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'task' => 'required|string|max:755',
            'indicator' => 'nullable|string',
            'goal' => 'nullable|string',
            'articulation_type' => 'nullable|in:pa_articulation,pmpa_articulation,pma_articulation,lc_articulation,other_articulation',
            'articulation_description' => 'nullable|string',
            'stakeholders' => 'nullable|string',
            'resources' => 'nullable|string',
            'start_date' => 'nullable|date',
            'estimated_date' => 'nullable|date',
            'evidence' => 'nullable|string',
        ]);

        // Reset all articulation fields to false
        $articulationFields = [
            'pa_articulation',
            'pmpa_articulation',
            'pma_articulation',
            'lc_articulation',
            'other_articulation'
        ];

        foreach ($articulationFields as $field) {
            $activity->$field = false;
        }

        // Set the selected articulation to true
        if ($request->has('articulation_type') && $request->articulation_type) {
            $activity->{$request->articulation_type} = true;
        }

        // Update other fields
        $activity->update($validated);
        notify()->success('la actividad se ha actualizado correctamente');
        return redirect()->route('admin.activities.show', $activity)
            ->with('success', 'Actividad actualizada correctamente');
    }


    public function updateDates(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'estimated_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Convertir las fechas a formato Carbon
        $activity->start_date = Carbon::parse($validated['start_date']);
        $activity->estimated_date = Carbon::parse($validated['estimated_date']);

        // Verificar si las fechas cambiaron para actualizar el estado
        if ($activity->isDirty(['start_date', 'estimated_date'])) {
            // Si la fecha estimada es anterior a hoy y está en revisión
            if ($activity->estimated_date->lt(now()) && $activity->status === 'UNDER_REVIEW') {
                $activity->status = 'DELAYOUT';
            }
        }

        $activity->save();
      notify()->info('Se actualizo!');
        return redirect()->back();
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activity $activity)
    {
    
            $activity->delete();
        notify()->info('La actividad se ha eliminado correctamente!');
        return redirect()->back();
    }

    public function markAsFinished(Activity $activity)
    {

          if ($activity->status === 'DRAFT') {
        // Actualizar el estado a UNDER_REVIEW
        $activity->update([
            'status' => 'UNDER_REVIEW',  
        ]);
        $this->notifyManager($activity, 'UNDER_REVIEW');
      return back()->with('success', 'El estado de la actividad ha sido actualizado a UNDER REVIEW');
    }
            if (!auth()->user()->can('view all activities')) {
            $activity->update([
                'status' => 'FINISHED',
                'completion_date' => now(),

            ]);

            // Notificar al manager
            $this->notifyManager($activity, 'FINISHED');
            
        
            return redirect()->back()
                ->with('warning', 'La actividad ya se puede volver a editar');
        } else {

            $activity->update([
                'status' => 'APPROVED',
                'completion_date' => $activity->completion_date === null ? now() : $activity->estimated_date,


            ]);
        
            // Notificar al usuario dueño de la actividad
            $this->notifyUser($activity, 'APPROVED', auth()->user());

            return redirect()->back()
                ->with('warning', 'La actividad ya se puede volver a editar');
        }


        // Actualiza el estado y registra la fecha/hora
        $activity->update([
            'status' => 'FINISHED',
        ]);

        return redirect()->back()
            ->with('success', 'Actividad marcada como finalizada correctamente');
    }



    private function notifyUser(Activity $activity, string $status, User $sender)
    {
        if (!$activity->workPlan || !$activity->workPlan->user) {
            return;
        }

        $messages = [
            'APPROVED' => "La actividad '{$activity->task}' ha sido APROBADA por {$sender->name}",
            'FINISHED' => "La actividad '{$activity->task}' ha sido COMPLETADA por {$sender->name}",
        ];

        Notification::create([
            'user_id' => $activity->workPlan->user->id,
            'activity_id' => $activity->id,
            'type' => 'activity_' . $status,
            'message' => $messages[$status] ?? "Estado de la actividad cambiado a {$status}",
            'read' => false
        ]);

    }




    private function notifyManager(Activity $activity, string $status, array $additionalData = [])
    {

         // Obtener todos los usuarios con el rol 'manager'
    $managers = User::role('manager')->get();
    if ($managers->isEmpty()) {
        return;
    }

    // Mensajes personalizados para cada estado
    $messages = [
        'UNDER_REVIEW' => "Nueva actividad para revisión: '{$activity->task}' enviada por " . auth()->user()->name,
        'FINISHED' => "La actividad '{$activity->task}' ha sido completada por " . auth()->user()->name,
        'APPROVED' => "La actividad '{$activity->task}' ha sido aprobada por " . auth()->user()->name
    ];

    if ($status === 'DATE_CHANGE_REQUEST') {
        $newDate = isset($additionalData['new_due_date']) 
            ? Carbon::parse($additionalData['new_due_date'])->format('d/m/Y')
            : 'Fecha no especificada';
        
        $reason = $additionalData['reason'] ?? 'Sin motivo especificado';
        $requester = $additionalData['requester'] ?? auth()->user()->name;

        $messages['DATE_CHANGE_REQUEST'] = "Solicitud de cambio de fecha para '{$activity->task}'. " .
                                         "Nueva fecha propuesta: {$newDate}. " .
                                         "Motivo: {$reason}. " .
                                         "Solicitado por: {$requester}";
    }

    $defaultMessage = "La actividad '{$activity->task}' ha cambiado a estado {$status}";

    // Crear notificación para cada manager
    foreach ($managers as $manager) {
        Notification::create([
            'user_id' => $manager->id,
            'activity_id' => $activity->id,
            'type' => 'activity_status_update',
            'subtype' => $status,
            'message' => $messages[$status] ?? $defaultMessage,
            'read' => false,
             'metadata' => json_encode([
                    'new_due_date' => $additionalData['new_due_date'] ?? null,
                    'reason' => $additionalData['reason'] ?? null,
                    'requester_id' => auth()->id(),
                    'request_hash' => $additionalData['request_hash'] ?? null,
            'created_at' => now(),
            'updated_at' => now()
             ]),      ]);
    }

 }
    


    public function notifications()
    {
        // Marcar todas como leídas al entrar a la vista
        auth()->user()->notifications()->unread()->update(['read' => true]);

        $notifications = auth()->user()->notifications()
            ->with('activity')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.activities.notifications', compact('notifications'));
    }

  public function manageEvidences()
{
    $activities = Activity::with(['workplan.user', ])
        ->whereNotNull('evidences')
        ->where('evidences', '!=', '[]')
        ->get();

    $workplans = Workplan::all(); // Asegúrate de tener el modelo Workplan importado

    return view('admin.activities.manage-evidences', compact('activities', 'workplans'));
}





public function requestDateChange(Request $request, Activity $activity)
{
    $validated = $request->validate([
        'new_due_date' => 'required|date|after_or_equal:today',
        'reason' => 'required|string|max:500'
    ]);
    // Notificar a todos los managers
    $this->notifyManager($activity, 'DATE_CHANGE_REQUEST', [
    'new_due_date' => $request->input('new_due_date'), 
    'reason' => $request->input('reason'), 
    'requester' => auth()->user()->name,
    'request_hash' => md5($request->input('new_due_date') . $request->input('reason'))
]);
    return back()->with('success', 'Solicitud de cambio de fecha enviada a los managers');
}

}
