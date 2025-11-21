<?php

namespace App\Models;

use App\Notifications\ActivityEditRequestNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Livewire\Volt\Methods\ProtectedMethod;

class Activity extends Model
{
    /** @use HasFactory<\Database\Factories\ActivityFactory> */
    use HasFactory;
    protected $fillable = [
        'work_plan_id',
        'activity_number',
        'task',
        'indicator',
        'goal',
        'pa_articulation',
        'pmpa_articulation',
        'pma_articulation',
        'lc_articulation',
        'other_articulation',
        'articulation_description',
        'stakeholders',
        'resources',
        'start_date',
        'status',
        'estimated_date',
        'completion_date',
        'evidences',
    ];

    protected $dates = [
        'start_date',
        'estimated_date',
        'created_at',
        'updated_at',
        
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'estimated_date' => 'date:Y-m-d',
        'pa_articulation' => 'boolean',
        'pmpa_articulation' => 'boolean',
        'pma_articulation' => 'boolean',
        'lc_articulation' => 'boolean',
        'other_articulation' => 'boolean',
        'completion_date' => 'date:Y-m-d',
        'evidences' => 'array',
    ];


    public function addEvidence($file)
    {
        $evidences = $this->evidences ?? [];

        // Guardar el archivo
        $path = $file->store("evidences/activity_{$this->id}", 'public');

        // Agregar al array
        $evidences[] = [
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'uploaded_at' => now()->toDateTimeString()
        ];

        $this->update(['evidences' => $evidences]);

        return $path;
    }



    

    // Método para obtener URLs de evidencias
  public function getEvidenceUrlsAttribute()
    {
        if (empty($this->evidences)) {
            return [];
        }

        return array_map(function ($evidence) {
            return [
                'url' => Storage::url($evidence['path']),
                'name' => $evidence['original_name'],
                'type' => $this->getFileType($evidence['path'])
            ];
        }, $this->evidences);
    }
    
    // Método auxiliar para determinar tipo de archivo
    protected function getFileType($path)
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
            'jpg', 'jpeg', 'png', 'gif' => 'image',
            'pdf' => 'pdf',
            'doc', 'docx' => 'word',
            'xls', 'xlsx' => 'excel',
            default => 'file'
        };
    }














    // En el modelo Activity
    public function uploadEvidence($file)
    {
        // Eliminar evidencia anterior si existe
        if ($this->evidence) {
            Storage::delete($this->evidence);
        }

        // Guardar el nuevo archivo en una carpeta específica por actividad
        $path = $file->store("evidences/activity_{$this->id}", 'public');

        // Actualizar el modelo
        $this->update(['evidence' => $path]);

        return $path;
    }

    // Asegúrate de tener este accessor para la URL
    public function getEvidenceUrlAttribute()
    {
        return $this->evidence ? Storage::url($this->evidence) : null;
    }

    public function getFileIconAttribute()
    {
        if (!$this->evidence) {
            return 'fa-file'; // Icono por defecto
        }

        $extension = strtolower(pathinfo($this->evidence, PATHINFO_EXTENSION));

        return match ($extension) {
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'fa-image',
            'pdf' => 'fa-file-pdf',
            'doc', 'docx' => 'fa-file-word',
            'xls', 'xlsx', 'csv' => 'fa-file-excel',
            'ppt', 'pptx' => 'fa-file-powerpoint',
            'zip', 'rar', '7z' => 'fa-file-archive',
            'txt' => 'fa-file-alt',
            default => 'fa-file'
        };
    }
public function getFileTypeAttribute()
{
    if (!$this->evidence) {
        return 'Archivo';
    }

    $extension = strtolower(pathinfo($this->evidence, PATHINFO_EXTENSION));
    
    return match($extension) {
        'jpg', 'jpeg', 'png', 'gif', 'webp' => 'Imagen',
        'pdf' => 'Documento PDF',
        'doc', 'docx' => 'Documento Word',
        'xls', 'xlsx', 'csv' => 'Hoja de cálculo',
        'ppt', 'pptx' => 'Presentación',
        'zip', 'rar', '7z' => 'Archivo comprimido',
        'txt' => 'Texto plano',
        default => 'Documento'
    };
}



    // En el modelo Activity
    public function getFileColorAttribute()
    {
        if (!$this->evidence) {
            return 'secondary';
        }

        $extension = strtolower(pathinfo($this->evidence, PATHINFO_EXTENSION));

        return match ($extension) {
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'info',
            'pdf' => 'danger',
            'doc', 'docx' => 'primary',
            'xls', 'xlsx', 'csv' => 'success',
            'ppt', 'pptx' => 'warning',
            'zip', 'rar', '7z' => 'secondary',
            default => 'dark'
        };
    }





    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id', 'workPlan');
    }
    
    
    public function count(){
        return $this->activities()->count();
    }

 
    // Relación directa al WorkPlan
    public function workPlan()
    {
        return $this->belongsTo(WorkPlan::class, 'work_plan_id', 'id');
    }

    // Relación directa al creador (acceso más rápido)
   public function creator()
    {
        return $this->hasOneThrough(
            User::class,
            WorkPlan::class,
            'id',            // Clave primaria en WorkPlan
            'id',            // Clave primaria en User
            'work_plan_id',  // FK en Activity que apunta a WorkPlan
            'created_by'     // FK en WorkPlan que apunta a User
        )->withDefault([
            'name' => 'Usuario no encontrado'
        ]);

    }




    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    public function isOverdue()
    {
        return !$this->completed_at && $this->due_estimated->isPast();
    }
    public function canBeEdited()
    {
        // Se puede editar si no ha pasado la fecha o si hay solicitud aprobada
        return now()->lte($this->estimated_date) || $this->edit_requested;
    }


        /*Protected static function booted()
        {
        static::creating(function ($activity) {
            if ($activity->status === 'UNDER_REVIEW') {
                $count = self::where('status', 'UNDER_REVIEW')
                    ->where('work_plan_id', $activity->work_plan_id)
                    ->count();

                if ($count >= 100) {
                    throw new \Exception('No se pueden tener más de 5 actividades en revisión en este plan de trabajo');
                }
            }
        });
    }*/
}