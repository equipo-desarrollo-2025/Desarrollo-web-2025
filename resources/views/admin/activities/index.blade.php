<x-layouts.app>  
     <div  class=" mb-2 flex justify-between items-center "> 
    <flux:breadcrumbs >
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.workplans.index')">
            Planes De Trabajo
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item >
            Cronograma
        </flux:breadcrumbs.item>
         </flux:breadcrumbs>
  </div>
<div>

<div class="container mx-auto py-8">
    <!-- Encabezado -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Cronograma Gantt</h1>
            <p class="text-gray-600">
                Plan de Trabajo: {{ $workplan->user }} ({{ $workplan->year }} - Q{{ $workplan->quarter }})
            </p>
        </div>
        <div class="flex space-x-2">
            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                UNDER_REVIEW: {{ $activities->where('status', 'UNDER_REVIEW')->count() }}
            </span>
            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">
                FINALIZADAS: {{ $activities->where('status', 'FINISHED')->count() }}
            </span>
        </div>
    </div>

    <!-- Diagrama de Gantt -->
    <div class="bg-white p-4 rounded-lg shadow-sm overflow-x-auto">
        <!-- Cabecera con fechas -->
        <div class="flex min-w-max border-b sticky top-0 bg-white z-10">
            <div class="w-64 font-medium">Actividad</div>
            @php
                $currentDate = $minDate->copy()->startOfWeek();
                $endDate = $maxDate->copy()->endOfWeek();
            @endphp
            @while($currentDate <= $endDate)
                <div class="w-16 text-center border-l {{ $currentDate->isWeekend() ? 'bg-gray-50' : '' }}">
                    <div class="text-xs">{{ $currentDate->format('D') }}</div>
                    <div class="font-medium">{{ $currentDate->format('d') }}</div>
                </div>
                @php $currentDate->addDay(); @endphp
            @endwhile
        </div>
        
        <!-- Filas de actividades -->
        @foreach($activities as $activity)
        <div class="flex min-w-max py-3 border-b hover:bg-gray-50">
            <!-- Columna de información -->
            <div class="w-64 flex items-center px-2">
                <div>
                    <div class="font-medium truncate">{{ $activity->task }}</div>
                    <div class="text-xs text-gray-500">
                        {{ $activity->status }} | 
                        {{ $activity->start_date->format('d/m/Y') }} - 
                        {{ $activity->estimated_date->format('d/m/Y') }}
                    </div>
                </div>
            </div>
            
            <!-- Columna de timeline -->
            <div class="flex-1 relative h-10">
                @php
                    $startPosition = max(0, $activity->start_date->diffInDays($minDate) / $minDate->diffInDays($maxDate) * 100);
                    $endPosition = min(100, $activity->estimated_date->diffInDays($minDate) / $minDate->diffInDays($maxDate) * 100);
                    $width = max(1, $endPosition - $startPosition);
                @endphp
                <div class="absolute top-1/2 transform -translate-y-1/2 h-6 rounded-md 
                    @if($activity->status == 'UNDER_REVIEW') bg-blue-500 
                    @else bg-yellow-500 @endif"
                    style="left: {{ $startPosition }}%; width: {{ $width }}%">
                    
                    <div class="absolute inset-0 flex items-center px-2 text-white text-xs truncate">
                        {{ $activity->task }}
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Botón de volver -->
    <div class="mt-6">
        
           class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
            Volver al detalle
        </a>
    </div>
</div>


</x-layouts.app>