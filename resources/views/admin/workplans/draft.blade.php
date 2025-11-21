
<x-layouts.app>
<main class="rounded-lg  border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
  
  <div class="mb-4 flex justify-between items-center px-4">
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







  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
    @foreach($workplan->activities as $activity)


    @if($activity->status != 'APPROVED' && $activity->status != 'FINISHED')
    <div x-data="{ open: false }" class="group relative">
      <!-- Tarjeta de actividad -->
      <div class="h-full flex flex-col p-5 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700/60">
        <!-- Encabezado con título y botón de opciones -->
        <div class="flex justify-between items-start mb-2">
          <h5 class="text-lg font-bold tracking-tight text-gray-900 dark:text-white truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
            {{ $activity->task ?? 'Actividad sin título'  }}
          </h5>

          <!-- Botón de tres puntos - POSICIÓN CORRECTA -->

          <button
            @click.stop="open = !open"
            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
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
          class="absolute right-0 top-10 z-50 bg-white dark:bg-gray-800 shadow-lg rounded-md border border-gray-200 dark:border-gray-700 w-32">
          <a
            href="{{ route('admin.activities.edit', $activity) }}"
            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
            Editar
          </a>

          <form
            action="{{ route('admin.activities.destroy', $activity) }}"
            method="POST"
            class="block w-full border-t border-gray-200 dark:border-gray-700">
            @csrf
            @method('DELETE')
            <button
              type="submit"
              class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700"
              onclick="return confirm('¿Estás seguro de eliminar esta actividad?')">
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
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
      </svg>
      <span class="sr-only">Crear Nueva Actividad</span>
    </button>
  </div>
  @endif
  @endcan




</main>

</x-layouts.app>