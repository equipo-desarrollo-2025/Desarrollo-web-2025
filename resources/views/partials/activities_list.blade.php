<div class="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
    @forelse ($activities as $activity)
     <div class="h-full flex flex-col p-5 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700/60">
            <div x-data="{ open: false }" class="group relative h-full flex flex-col">
            <!-- Card Header -->
            <div class="flex justify-between items-center">
                <!-- Status Badge -->
                @if ($activity->estimated_date <= now() && $activity->status === 'UNDER_REVIEW')
                <div class="alert alert-warning px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                    Incumplida
                </div>
                @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium 
                    {{ [
                        'UNDER_REVIEW' => 'bg-amber-100 text-amber-800',
                        '' => 'bg-blue-100 text-blue-800',
                        'FINISHED' => 'bg-emerald-100 text-emerald-800',
                        'DELAYOUT' => 'bg-red-100 text-red-800',
                        'COMPLETED' => 'bg-green-100 text-green-800'
                    ][$activity->status] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ match($activity->status) {
                        'UNDER_REVIEW' => 'En proceso',
                        'DELAYOUT' => 'Incumplido', 
                        'FINISHED' => 'Completado',
                        default => str_replace('_', ' ', $activity->status)
                    } }}
                </span>
                @endif

                <!-- Options Button -->
                @can('create activities')
                <button 
                    @click.stop="open = !open" 
                    class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                    </svg>
                </button>
                @endcan
            </div>

            <!-- Card Content -->
            <a href="{{ route('admin.activities.show', $activity) }}" class="flex-1 flex flex-col">
                <!-- Title -->
              <h3 class="mt-1 text-base font-medium text-gray-900 line-clamp-2">
                {{ $activity->task }}
            </h3>

                <!-- Footer -->
                <div class="mt-auto">
                    <div class="pt-2 border-t border-gray-200 dark:border-gray-400">
                        <!-- User and Details Link -->
                        <div class="flex flex-col">
                            <div class="flex items-center text-xs text-gray-600">
                                <i class="fas fa-user mr-1"></i>
                               <span class="truncate max-w-[120px]">{{ $activity->workPlan?->user?->name ?? 'N/A' }}</span>
                                @if($activity->workPlan?->user_id == auth()->id())
                                    <span class="ml-1 bg-blue-100 text-blue-800 text-xxs px-1 py-0.5 rounded">Tuyo</span>
                                @endif
                            </div>
                            
                            <a href="{{ route('admin.activities.show', $activity) }}" class="text-blue-600 hover:underline text-xs mt-1">
                                Ver detalles
                            </a>
                        </div>

                        <!-- Date -->
                        @if($activity->estimated_date)
                        <div class="absolute bottom-3 right-3 flex items-center text-gray-900 dark:text-gray-600 text-xs">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $activity->estimated_date->format('d/m/Y') }}
                        </div>
                        @endif
                    </div>
                </div>
            </a>

            <!-- Dropdown Menu -->
            @can('create activities')
            <div 
                x-show="open"
                @click.away="open = false"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute right-0 top-8 z-50 bg-white dark:bg-gray-800 shadow-lg rounded-md border border-gray-200 dark:border-gray-700 w-32"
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
            @endcan
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-10 text-gray-500">
        No se encontraron actividades
    </div>
    @endforelse
</div>




