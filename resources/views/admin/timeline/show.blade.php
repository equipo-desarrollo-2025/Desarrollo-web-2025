<x-layouts.app>
    <div  class=" mb-2 flex justify-between items-center "> 
    <flux:breadcrumbs >
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.workplans.index',$workplan)">
            Planes De Trabajo
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.workplans.edit',$workplan)">
            Actividades
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item >
            Cronograma
        </flux:breadcrumbs.item>
         </flux:breadcrumbs>
  </div>
<div> 


<div class="container mx-auto py-8">
    <!-- Encabezado con filtros -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold">Cronograma</h1>
            <p class="text-gray-600 dark:text-gray-400">
                Plan de Trabajo: {{ $workplan->user->name }} ({{ $workplan->year }} - Q{{ $workplan->quarter }})
            </p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
            <!-- Selector de mes -->
            <div class="flex items-center gap-2">
                <label for="month-selector" class="text-sm font-medium text-gray-700 dark:text-gray-300">Filtrar por mes:</label>
                <select id="month-selector" class="block w-full md:w-40 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @php
                        $currentMonth = request()->input('month', now()->month);
                        $months = [
                            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                        ];
                    @endphp
                    @foreach($months as $key => $month)
                        <option value="{{ $key }}" {{ $key == $currentMonth ? 'selected' : '' }}>{{ $month }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Contadores -->
            <div class="flex space-x-2">
            
                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs dark:bg-blue-900 dark:text-blue-200">
                    Proceso: {{ $inProgressCount }}
                </span>
            </div>
        </div>
    </div>

    <!-- Diagrama de Gantt -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm overflow-x-auto border border-gray-200 dark:border-gray-700">
        <!-- Cabecera con fechas (solo del mes seleccionado) -->
        <div class="flex  w-240 border-b border-gray-200 dark:border-gray-700 sticky top-0 bg-white dark:bg-gray-800 z-10">
            <div class="w-80 font-medium px-2 dark:text-white">Actividad</div>
            @php
                $year = $workplan->year;
                $month = request()->input('month', now()->month);
                $daysInMonth = Carbon\Carbon::create($year, $month)->daysInMonth;
                $firstDay = Carbon\Carbon::create($year, $month, 1);
            @endphp
            
            @for($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $currentDate = Carbon\Carbon::create($year, $month, $day);
                @endphp
                <div class="w-10 text-center border-l border-gray-200 dark:border-gray-700 {{ $currentDate->isWeekend() ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                    <div class="text-xs dark:text-gray-300">{{ $currentDate->isoFormat('dd') }}</div>
                    <div class="font-medium text-sm dark:text-white">{{ $currentDate->format('d') }}</div>
                </div>
            @endfor
        </div>
        
        <!-- Filas de actividades (filtradas por mes) -->
        @foreach($activities as $activity)
            @php
                // Filtrar actividades que ocurren en el mes seleccionado
                $activityStart = Carbon\Carbon::parse($activity->start_date);
                $activityEnd = Carbon\Carbon::parse($activity->estimated_date);
                $showActivity = ($activityStart->month == $month || $activityEnd->month == $month) || 
                               ($activityStart->month <= $month && $activityEnd->month >= $month);
            @endphp
            
            @if($showActivity)
            <div class="flex min-w-max py-2 border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                <!-- Columna de información -->
                <div class="w-48 flex items-center px-2">
                    <div class="w-full">
                        <div class="font-medium truncate group relative" title="{{ $activity->task }}">
                            <span class="inline-block max-w-[140px] truncate dark:text-white">{{ $activity->task }}</span>
                            
                            <!-- Tooltip -->
                            <div class="hidden group-hover:block absolute top-full left-0 bg-gray-900 text-white text-xs px-2 py-1 rounded mt-1 z-50 max-w-[200px]">
                                {{ $activity->task }}
                                <div class="absolute w-2 h-2 bg-gray-900 rotate-45 -top-1 left-3"></div>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 truncate">
                            {{ $activity->status }} | 
                            {{ $activity->start_date->format('d/m') }} - 
                            {{ $activity->estimated_date->format('d/m') }}
                        </div>
                    </div>
                </div>
                
                <!-- Columna de timeline -->
                <div class="flex-1 relative h-10">
                    @php
                        $startDate = $activity->start_date->copy()->startOfDay();
                        $endDate = $activity->estimated_date->copy()->startOfDay();
                        
                        // Ajustar fechas para el mes visualizado
                        $viewStart = $firstDay->copy();
                        $viewEnd = $firstDay->copy()->endOfMonth();
                        
                        $adjustedStart = $startDate->lt($viewStart) ? $viewStart : $startDate;
                        $adjustedEnd = $endDate->gt($viewEnd) ? $viewEnd : $endDate;
                        
                        $startPosition = max(0, $viewStart->diffInDays($adjustedStart, false));
                        $endPosition = min($daysInMonth, $viewStart->diffInDays($adjustedEnd, false) + 1);
                        $left = max(0, ($startPosition / $daysInMonth) * 100);
                        $width = max(1, (($endPosition - $startPosition) / $daysInMonth) * 100);
                    @endphp
                    
                    <div class="absolute top-1/2 -translate-y-1/2 h-5 rounded-sm 
                              @if($activity->status == 'UNDER_REVIEW') bg-blue-400 
                              @elseif($activity->status == 'APPROVED') bg-green-400 
                              @elseif($activity->status == 'FINISHED') bg-emerald-400 
                              @else bg-yellow-400 @endif"
                         style="left: {{ $left }}%; width: {{ $width }}%">
                         
                         <div class="absolute inset-0 flex items-center px-1 text-white text-[10px] leading-tight truncate">
                             {{ \Illuminate\Support\Str::limit($activity->task, 15) }}
                         </div>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>
</div>

<script>
    // Manejar cambio de mes
    document.getElementById('month-selector').addEventListener('change', function() {
        const month = this.value;
        const url = new URL(window.location.href);
        url.searchParams.set('month', month);
        window.location.href = url.toString();
    });
</script>







</x-layouts.app>