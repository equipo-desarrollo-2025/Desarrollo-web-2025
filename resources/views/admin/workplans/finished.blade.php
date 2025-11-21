
<x-layouts.app>

  <main class="px-6 py-4 rounded-lg  border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
  
  <div class=" flex justify-between items-center px-2">
    <flux:breadcrumbs>
      <flux:breadcrumbs.item :href="Route('dashboard')">
        Dashboard
      </flux:breadcrumbs.item>
      <flux:breadcrumbs.item :href="Route('admin.workplans.index')">
        Planes De Trabajo
      </flux:breadcrumbs.item>
      <flux:breadcrumbs.item>
        Actividades
      </flux:breadcrumbs.item>
    </flux:breadcrumbs>

  </div>



  <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6 px-6">
    <div class="flex items-center justify-between"> <!-- Contenedor flex para alinear horizontalmente -->
      <div> <!-- Contenedor del texto (a la izquierda) -->
        <h3 class="text-lg font-medium text-gray-900 dark:text-white">
          {{ $workplan->user->name }}
        </h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">
          {{ $workplan->dependency->name }} • {{ $workplan->year }}
        </p>
      </div>

    </div>
  </div>



  <!-- Botón "Crear Nueva Actividad" como primera card -->
  @can('create activities')
  @if($workplan->status != 'finished')
  <div class="fixed bottom-8 right-10 z-60">
    <button id="addActivityBtn" onclick="showModal()"
      class="p-4 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 transition-all transform hover:scale-110">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
      </svg>
      <span class="sr-only">Crear Nueva Actividad</span>
    </button>
  </div>
  @endif
  @endcan



    <div class="flex items-center justify-between w-full py-5 font-medium rtl:text-right text-gray-500 hover:text-gray-700 dark:hover:text-white ">
        <span class="flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-green-500" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
          Actividades Cumplidas ({{ $workplan->activities->whereIn('status', ['APPROVED', 'FINISHED'])->count() }}) </span>
        </div>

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
              @if ($activity->status === 'FINISHED')
                   <div class="mt-4 flex items-center text-sm text-gray-500 dark:text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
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
              @else
                   <div class="mt-4 flex items-center text-sm text-gray-500 dark:text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Completado: {{ $activity->updated_at->format('d/m/Y') }}</span>
              </div>
              <div class="mt-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-green-200">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                  Finalizada
                </span>
              </div>
                  
              @endif
             
            </div>
          </a>
          @endif
          @endforeach

        </div>
      </div>
</main>







</x-layouts.app>