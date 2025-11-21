<x-layouts.app>

  <div  class=" mb-4 flex justify-between items-center "> 
    <flux:breadcrumbs >
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.workplans.index')">
            Planes De Trabajo
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.workplans.edit',$activity->workPlan)">
            Actividades
        </flux:breadcrumbs.item>
         <flux:breadcrumbs.item >
            Actividad
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

 @canany(['create activities', 'view all activities'])
      <div class="flex space-x-2">
        @if($activity->status != 'APPROVED' && $activity->status != 'FINISHED' && $activity->workPlan->status != 'finished')
          <form action="{{ route('admin.activities.finish', $activity) }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit" 
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm">
              @can('create activities')
                Marcar como completado
              @elsecan('view all activities')
                Finalizar
              @endcan
            </button>
          </form>
        @endif
      </div>
    @endcanany
  </div>

<div class="mb-4">
 <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-700 dark:to-gray-600 p-6 border-b rounded-lg border-gray-200 dark:border-gray-700">
    <div class="flex justify-between items-start">
        
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $activity->task }}</h1>
            <div class="mt-2 flex items-center">
                <div class="flex justify-between items-start">  
                    
                    @if ($activity->estimated_date <= now() && $activity->status === 'UNDER_REVIEW')
                    <div class="alert alert-warning px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                        Imcumplida
                    </div>              
                    @else  
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                      {{
                  [
                    'UNDER_REVIEW' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                    'DRAFT' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                    'FINISHED' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200',
                    'DELAYOUT' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                    'APPROVED' => 'bg-purple-100 text-gray-800 dark:bg-blue-900 dark:text-purple-200'
                  ][$activity->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                }}">
                {{
                  match($activity->status) {
                    'UNDER_REVIEW' => 'En proceso',
                    'DELAYOUT' => 'Incumplido',
                    'FINISHED' => 'completado',
                    'DRAFT' => 'Borrador',
                    'APPROVED' => 'finalizado',
                    default => str_replace('_', ' ', $activity->status)
                  }
                }}
              </span>
              @endif
            </div>
              
          <span class="ml-3 text-sm text-gray-500 dark:text-gray-400">
            {{ $activity->created_at->diffForHumans() }}
          </span>
        </div>
      </div>
    </div>
</div>


 

   <!-- Datos principales -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Columna izquierda -->
    <div class="space-y-4">
        <!-- Articulación seleccionada -->
        <div class="mb-4">                
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Tipo de Articulación</h3>             
            <div class="flex flex-wrap gap-2">
                @if($activity->pa_articulation)
                    <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm">Plan de Acción</span>
                @endif
                @if($activity->pmpa_articulation)
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">Plan de Mejoramiento de Programas Académicos</span>
                @endif
                @if($activity->pma_articulation)
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">PMA</span>
                @endif
                @if($activity->lc_articulation)
                    <span class="px-3 py-1 bg-teal-100 text-teal-800 rounded-full text-sm">LC</span>
                @endif
                @if($activity->other_articulation)
                    <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm">Otro</span>
                @endif
            </div>
            @if($activity->articulation_description)
                <p class="mt-2 text-gray-600 dark:text-gray-400">{{ $activity->articulation_description }}</p>
            @endif
        </div>

        @if($activity->indicator)
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">Indicador</h3>
            <p class="text-gray-600 dark:text-gray-400">{{ $activity->indicator }}</p>
        </div>
        @endif

        @if($activity->goal)
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">Meta</h3>
            <p class="text-gray-600 dark:text-gray-400">{{ $activity->goal }}</p>
        </div>
        @endif
          @if($activity->stakeholders)
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">Involucrados</h3>
            <p class="text-gray-600 dark:text-gray-400">{{ $activity->stakeholders }}</p>
        </div>
        @endif
    </div>

    <!-- Columna derecha -->


<div class="card border border-gray-200 rounded-lg p-4" style="height: 210px; overflow-y: auto;">
  
  @if(!empty($activity->evidences))
    <div class="">
      <div class="row  text-gray-700">
        @foreach($activity->evidence_urls as $evidence)
          <div class="col-md-6 col-lg-4 ">
            <div class="card shadow-sm ">
              <div class="card-body d-flex flex-column" style="max-height: 160px; overflow: hidden;">
                <div class="d-flex align-items-start ">
                  <!-- Icono a la izquierda -->
                  <div class="me-3">
                    @switch($evidence['type'])
                      @case('image')<i class="fas fa-file-image fa-2x text-primary"></i>@break
                      @case('pdf')<i class="fas fa-file-pdf fa-2x text-danger"></i>@break
                      @case('word')<i class="fas fa-file-word fa-2x text-primary"></i>@break
                      @case('excel')<i class="fas fa-file-excel fa-2x text-success"></i>@break
                      @default<i class="fas fa-file fa-2x text-secondary"></i>
                    @endswitch
                  </div>
                  
                  <!-- Contenido a la derecha -->
                  <div class="flex-grow-1" style="overflow: hidden;">
                    <h6 class="mb-1 text-truncate" title="{{ $evidence['name'] }}">
                               <p class="text-gray-600 dark:text-gray-400">   {{ $evidence['name'] }}</p>
                    </h6>
                    <small class="text-muted d-block mb-2">
                      @switch($evidence['type'])
                        @case('image') Imagen @break
                        @case('pdf') PDF @break
                        @case('word') Word @break
                        @case('excel') Excel @break
                        @default Archivo
                      @endswitch
                    </small>
                  </div>
                </div>
                
                <div class="mt-auto btn-group btn-group-sm">
                  <a href="{{ $evidence['url'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-eye"></i>
                  </a>
                  <a href="{{ $evidence['url'] }}" download class="btn btn-outline-success btn-sm">
                    <i class="fas fa-download"></i>
                  </a>
                  <button class="btn btn-outline-danger btn-sm delete-evidence" 
                          data-url="{{ route('activities.delete_evidence', [$activity->id, $loop->index]) }}">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <div class=""> 
    <div class="card-header">
        <p class="text-gray-600 dark:text-gray-400">Subir evidencias</p>
    </div>
    <div class="card-body">
      <form action="{{ route('activities.upload', $activity->id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
        @csrf
        
        <div class="form-group">

          <input type="file" class="form-control-file" id="evidences" name="evidences[]" multiple required>
          
          <small class="form-text text-muted">
               <p class="text-gray-600 dark:text-gray-400"> Formatos: PDF, Word, Excel, JPG, PNG (Máx. 2MB cada uno)</p>
          </small>
        </div>
        
        <button type="submit" class="btn btn-primary mt-3">
          <i class="fas fa-upload"></i> Subir evidencias
        </button>
      </form>
    </div>
  </div>
</div>


</div>
</div>








<!-- Fechas de creación/actualización -->
<div class="flex justify-between items-center mt-6 pt-4 border-t text-sm text-gray-500 dark:text-gray-400">
    <!-- Div izquierdo (creación/actualización) -->
    <div>
        <p>Creado: {{ $activity->created_at->format('d/m/Y H:i') }}</p>
        <p>Actualizado: {{ $activity->updated_at->format('d/m/Y H:i') }}</p>
    </div>

    <!-- Div derecho (fechas previstas/estimadas) -->
    <div class="text-right">
    <div>
        @if($activity->start_date)
            <p>Previsto: {{ $activity->start_date->format('d/m/Y') }}</p>           
        @endif
        @if($activity->estimated_date)       
            <p>Estimado: {{ $activity->estimated_date->format('d/m/Y') }}</p>         
        @endif 
    </div>  
        @can('view all activities')
            @if ($activity->estimated_date <= now())
                @if($activity->status != 'APPROVED' && $activity->status != 'FINISHED')
                    <a href="{{ route('admin.activities.edit', $activity) }}" 
                       class="inline-block mt-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition text-sm">
                        Editar Fechas
                    </a>
                @endif
            @endif
        @endcan
    </div>
</div></div>




<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar eliminación de evidencias
    document.querySelectorAll('.delete-evidence').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (confirm('¿Estás seguro de eliminar esta evidencia?')) {
                const cardContainer = this.closest('.col-md-6, .col-lg-4');
                const deleteUrl = this.dataset.url;
                
                fetch(deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        cardContainer.remove();
                        
                        // Mostrar toast de Bootstrap
                        const toastEl = document.getElementById('notificationToast');
                        const toast = new bootstrap.Toast(toastEl);
                        document.getElementById('toastMessage').textContent = 'Evidencia eliminada correctamente';
                        toast.show();
                        
                        if (document.querySelectorAll('.delete-evidence').length === 0) {
                            setTimeout(() => location.reload(), 1500); // Recarga después de 1.5 segundos
                        }
                    } else {
                        throw new Error(data.error || 'Error al eliminar');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar la evidencia: ' + error.message);
                });
            }
        });
    });
});
</script>

<!-- Agrega este HTML para el toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="notificationToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-success text-white">
            <strong class="me-auto">Éxito</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage"></div>
    </div>
</div>









<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('form').addEventListener('submit', function(e) {
        const form = e.target;
        const formData = new FormData(form);
        const xhr = new XMLHttpRequest();
        
        xhr.upload.addEventListener('progress', function(e) {
            if (e.lengthComputable) {
                const percentComplete = Math.round((e.loaded / e.total) * 100);
                const event = new CustomEvent('upload-progress', { detail: { progress: percentComplete } });
                form.dispatchEvent(event);
            }
        }, false);
        
        xhr.open(form.method, form.action, true);
        xhr.send(formData);
    });
});
</script>


<!-- jQuery (opcional pero útil) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap Bundle JS (incluye Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</x-layouts.app>