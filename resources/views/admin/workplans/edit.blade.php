<x-layouts.app>


<html class="dark"> <!-- Asegúrate de que esto esté presente -->
<body>
  <main class="rounded-lg border-gray-100 dark:border-gray-700 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900">
    <div class="mb-2 flex justify-between items-center px-4">
      <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="Route('dashboard')" class="dark:text-gray-300">
          Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.workplans.index')" class="dark:text-gray-300">
          Planes De Trabajo
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item class="dark:text-gray-300">
          Actividades
        </flux:breadcrumbs.item>
      </flux:breadcrumbs>

      <a href="{{ route('workplans.export-activities', $workplan->id) }}" 
         class="bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-800 text-white px-4 py-2 rounded flex items-center">
        <i class="fas fa-file-excel mr-2"></i>Exportar
      </a>
    </div>

    <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6 px-6">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="text-lg font-medium text-gray-900 dark:text-white">
            {{ $workplan->user->name }}
          </h3>
          <p class="text-sm text-gray-500 dark:text-gray-400">
            {{ $workplan->dependency->name }} • {{ $workplan->year }}
          </p>
        </div>
        <div>
          <a href="{{ route('admin.workplans.timeline', $workplan) }}" class="inline-block">
            <button class="px-4 py-2 bg-gray-600 dark:bg-gray-700 text-white rounded-lg hover:bg-red-700 dark:hover:bg-red-800 transition">
              Cronograma
            </button>
          </a>
        </div>
      </div>
    </div>
  </main>
</body>
</html>




<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-6" >
  @foreach($workplan->activities as $activity)
   
          
    @if($activity->status != 'APPROVED' && $activity->status != 'FINISHED' && $activity->status != 'DRAFT')
    <div x-data="{ open: false }" class="group relative">
      <!-- Tarjeta de actividad -->
      <div class="h-full flex flex-col p-5 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700/60">
        <!-- Encabezado con título y botón de opciones -->
        <div  class="flex justify-between items-start mb-2">
          <h5 class="text-lg font-bold tracking-tight text-gray-900 dark:text-white truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors" >
            {{ $activity->task ?? 'Actividad sin título'  }}           
            </h5>
          
          <!-- Botón de tres puntos - POSICIÓN CORRECTA -->
         
          <button 
            @click.stop="open = !open" 
            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
            </svg>
          </button>
        </div>
        <a href="{{ route('admin.activities.show', $activity) }}" class="flex-1 flex flex-col">
        <!-- Descripción -->
        <p class="font-normal text-gray-700 dark:text-gray-400 mb-3 line-clamp-3 flex-1">
          {{ $activity->goal ?? 'Sin descripción' }}
        </p>
          
          <!-- Pie de tarjeta -->
          <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
            <!-- Estado y fecha -->
            <div class="flex flex-wrap justify-between items-center gap-2">
              <!-- Badge de estado -->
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
                  ][$activity->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                }}">
                {{
                  match($activity->status) {
                    'UNDER_REVIEW' => 'En proceso',
                    'DELAYOUT' => 'Incumplido',
                    'FINISHED' => 'Finalizado',
                    'DRAFT' => 'Borrador',
                    'REJECTED' => 'Rechazado',
                    default => str_replace('_', ' ', $activity->status)
                  }
                }}
              </span>
               @endif
              
              <!-- Fecha -->
              @if($activity->estimated_date)
              <div class="flex items-center text-xs text-gray-500 dark:text-gray-400">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $activity->estimated_date->format('d/m/Y') }}
              </div>
              @endif
            </div>
          </div>
        </a>

        <!-- Menú desplegable - POSICIÓN CORRECTA -->
         
          @can('create activities')
           @if($workplan->status === 'process')
           <div 
          x-show="open"
          @click.away="open = false"
          class="absolute right-0 top-10 z-50 bg-white dark:bg-gray-800 shadow-lg rounded-md border border-gray-200 dark:border-gray-700 w-32"
        >
          <a 
            href="{{ route('admin.activities.edit', $activity) }}" 
            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700"
          >
            Editar
          </a>
         
          <form 
            action="{{ route('admin.activities.destroy', $activity) }}" 
            method="POST"
            class="block w-full border-t border-gray-200 dark:border-gray-700"
          >
            @csrf
            @method('DELETE')
            <button 
              type="submit" 
              class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700"
              onclick="return confirm('¿Estás seguro de eliminar esta actividad?')"
            >
              Eliminar
            </button>
          </form>
        </div>
        @endif
        @endcan
      </div>
    </div>
    @endif
    @endforeach
  </div>           















    <!-- Botón "Crear Nueva Actividad" como primera card -->
   @can('create activities')
 @if($workplan->status != 'finished')
<div class="fixed bottom-8 right-10 z-60">
  <button id="addActivityBtn" onclick="showModal()" 
          class="p-4 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 transition-all transform hover:scale-110">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
    </svg>
    <span class="sr-only">Crear Nueva Actividad</span>
  </button>
</div>
 @endif
@endcan

<!-- Modal -->
<div id="activityModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
  <!-- Fondo oscuro con efecto blur -->
  <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" aria-hidden="true"></div>
  
  <!-- Contenido del modal - Contenedor principal centrado -->
  <div class="fixed inset-0 flex items-center justify-center p-4">
    <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl overflow-hidden w-full max-w-4xl mx-auto border border-gray-200 dark:border-gray-700">
      <!-- Encabezado con degradado -->
      <div class="bg-gradient-to-r from-blue-400 to-blue-600 dark:from-blue-700 dark:to-blue-800 p-6">
        <h3 class="text-xl font-semibold text-white flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          Nueva Actividad
        </h3>
      </div>
 <!-- Cuerpo del modal -->
      <div class="p-6">
        <form id="activityForm" action="{{ route('admin.activities.store') }}" method="POST">
          @csrf
          <input type="hidden" name="work_plan_id" value="{{ $workplan->id }}">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
  <!-- Columna Izquierda -->
            <div class="space-y-4">
              <!-- Nombre de la Actividad -->
              <div>
                <label for="task" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Nombre de la actividad <span class="text-red-500">*</span>
                </label>
                <input type="text" id="task" name="task" required
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                       placeholder="Ingrese el nombre de la actividad">
              </div>
              
              <!-- Indicador -->
              <div>
                <label for="indicator" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Indicador</label>
                <input type="text" id="indicator" name="indicator"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                       placeholder="Indicador de cumplimiento">
              </div>
              
              <!-- Objetivo -->
              <div>
                <label for="goal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta</label>
                <textarea id="goal" name="goal" rows="3"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                          placeholder="Describa el objetivo de la actividad"></textarea>
              </div>
              
              <!-- Fechas -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Fecha de Prevista</label>
                  <input type="date" id="start_date" name="start_date"
                         class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200">
                </div>

                <div>
                  <label for="estimated_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Fecha estimada</label>
                  <input type="date" id="estimated_date" name="estimated_date"
                         class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200">
                </div>
              </div>
            </div>
            
            <!-- Columna Derecha -->
            <div class="space-y-4">
              <!-- Tipo de Articulación -->
              <fieldset class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                <legend class="px-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Tipo de Articulación <span class="text-red-500">*</span>
                </legend>
                <div class="mt-2 space-y-3">
                  <div class="flex items-center">
                    <input id="pa_articulation" name="articulation_type" type="radio" value="pa_articulation" 
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="pa_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">PA</label>
                  </div>
                  <div class="flex items-center">
                    <input id="pmpa_articulation" name="articulation_type" type="radio" value="pmpa_articulation"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="pmpa_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">PMPA</label>
                  </div>
                  <div class="flex items-center">
                    <input id="pma_articulation" name="articulation_type" type="radio" value="pma_articulation"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="pma_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">PMA</label>
                  </div>
                  <div class="flex items-center">
                    <input id="lc_articulation" name="articulation_type" type="radio" value="lc_articulation"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="lc_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">LC</label>
                  </div>
                  <div class="flex items-center">
                    <input id="other_articulation" name="articulation_type" type="radio" value="other_articulation"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="other_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">Otro</label>
                  </div>
                </div>
              </fieldset>
              
              <!-- Descripción de Articulación (condicional) -->
              <div id="articulationDescriptionContainer" class="hidden transition-all duration-300 ease-in-out">
                <label for="articulation_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Descripción de Articulación</label>
                <textarea id="articulation_description" name="articulation_description" rows="2"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                          placeholder="Especifique el tipo de articulación"></textarea>
              </div>
              
              <!-- Interesados -->
              <div>
                <label for="stakeholders" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Involucrados</label>
                <textarea id="stakeholders" name="stakeholders" rows="3"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                          placeholder="Liste los interesados en esta actividad"></textarea>
              </div></div></div>
               <!-- Botones -->
          <div class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
            <button type="button" onclick="closeModal()"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
              Cancelar
            </button>
            <button type="submit" name="draft" value="true"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-gray-500 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-200">
              Guardar borrador
            </button>
            <button type="submit" name="submit" value="true"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30">
              Enviar actividad
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
 </div>
</div>





      
  





<!-- Acordeón para actividades terminadas -->
<div id="accordion-flush" data-accordion="collapse" class="mb-8">
  <h2 id="accordion-flush-heading-1">
    <button type="button" class="flex items-center justify-between w-full py-5 font-medium rtl:text-right text-gray-500 hover:text-gray-700 dark:hover:text-white border-b border-gray-200 dark:border-gray-700 dark:text-gray-400 gap-3 transition-colors duration-200" data-accordion-target="#accordion-flush-body-1" aria-expanded="false" aria-controls="accordion-flush-body-1">
      <span class="flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-green-500" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
         Actividades Cumplidas ({{ $workplan->activities->whereIn('status', ['APPROVED', 'FINISHED'])->count() }}) </span>
      <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0 transition-transform duration-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
      </svg>
    </button>
  </h2>

  <div id="accordion-flush-body-1" class="hidden" aria-labelledby="accordion-flush-heading-1">
    <div class="pb-5 border-b border-gray-200 dark:border-gray-700">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($workplan->activities as $activity)
          @if(in_array($activity->status, ['APPROVED', 'FINISHED']))
             <a href="{{ route('admin.activities.show', $activity) }}" class="group">
              <div class="h-full p-4 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                <h5 class="text-lg font-semibold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors truncate">
                  {{ $activity->task ?? 'Actividad sin título' }}
                </h5>
                <p class="text-gray-600 dark:text-gray-300 mt-2 line-clamp-2">
                  {{ $activity->goal ?? 'Sin descripción' }}
                </p>
                <div class="mt-4 flex items-center text-sm text-gray-500 dark:text-gray-400">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  <span>Completado: {{ $activity->updated_at->format('d/m/Y') }}</span>
                </div>
                <div class="mt-2">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    Cumplida
                  </span>
                </div>
              </div>
              </a>
          @endif
        @endforeach
             
      </div>
    </div>

  </div></div></main>


  



    <script>
        forms = document.querySelectorAll('.delete-form');

        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();

                Swal.fire({
                    title: "Estas seguro?",
                    text: "No podras revertir esto, se borraran todos los planes de trabajos asociados!",
                    icon: "Advertebcia",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "si, eliminar!",

                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
  


<!-- Script para mostrar/ocultar descripción -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const otherRadio = document.getElementById('other_articulation');
    const descriptionContainer = document.getElementById('articulationDescriptionContainer');
    
    // Escuchar cambios en los radio buttons
    document.querySelectorAll('input[name="articulation_type"]').forEach(radio => {
      radio.addEventListener('change', function() {
        if (this.value === 'other_articulation') {
          descriptionContainer.classList.remove('hidden');
          descriptionContainer.classList.add('animate-fadeIn');
        } else {
          descriptionContainer.classList.add('hidden');
          descriptionContainer.classList.remove('animate-fadeIn');
        }
      });
    });
  });
  
  function closeModal() {
    document.getElementById('activityModal').classList.add('hidden');
  }
</script>

<!-- Estilos CSS para animaciones -->
<style>
  .animate-fadeIn {
    animation: fadeIn 0.3s ease-in-out;
  }
  
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>


<script>
  // Mostrar modal no borrar hasta que funcione
  document.getElementById('addActivityBtn').addEventListener('click', function() {
    document.getElementById('activityModal').classList.remove('hidden');
   document.body.style.overflow = 'hidden';
   
  });
  
  // Ocultar modal
  function closeModal() {
    document.getElementById('activityModal').classList.add('hidden');
    document.body.style.overflow = '';
  }
  
  // Cerrar al hacer clic fuera del contenido
  document.getElementById('activityModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeModal();
    }
  });
  
  // Cerrar con Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('activityModal').classList.contains('hidden')) {
      closeModal();
    }
  });
</script>



</div>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</x-layouts.app>