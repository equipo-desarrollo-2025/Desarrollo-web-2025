<x-layouts.app>



 <main class="px-6 py-4 rounded-lg  border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
   
<!-- Filtros y controles -->
<div class="flex justify-between items-center mb-6 px-2">
    <form method="GET" action="{{ route('admin.timeline.index') }}" class="flex space-x-2">
        <!-- Filtro por año -->
       
        <!-- Selector de Mes -->
        <select name="month" class="bg-white rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">Todos los meses</option>
            @foreach(range(1, 12) as $month)
                <option value="{{ $month }}" 
                        @if($selectedMonth == $month) selected @endif
                        @if(!$selectedMonth && $month == $currentMonth) selected @endif>
                    {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}
                    @if($month == $currentMonth) (Actual) @endif
                </option>
            @endforeach
        </select>
     
        <!-- Selector de Año -->
        <select name="year" class="bg-white rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">Todos los años</option>
            @foreach($availableYears as $year)
                <option value="{{ $year }}" 
                        @if($selectedYear == $year) selected @endif
                        @if(!$selectedYear && $year == $currentYear) selected @endif>
                    {{ $year }}
                    @if($year == $currentYear) (Actual) @endif
                </option>
            @endforeach
        </select>
        
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            Filtrar
        </button>
        
        @if($selectedYear || $selectedMonth)
            <a href="{{ route('admin.timeline.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                Limpiar filtros
            </a>
        @endif
    </form>

    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Exportar
            </button>
</div>


    @foreach($paginatedMonths as $monthData)
        @php
            $year = $monthData->year;
            $monthNum = $monthData->month;
            $monthName = \Carbon\Carbon::createFromDate($year, $monthNum, 1)->locale('es')->translatedFormat('F');
            $monthKey = str_pad($monthNum, 2, '0', STR_PAD_LEFT);
            $activitiesForMonth = $groupedActivities[$year][$monthKey] ?? [];
            $completionPercentage = $monthData->activity_count > 0 ? round((count($activitiesForMonth) / $monthData->activity_count) * 100) : 0;
        @endphp


                    


               @php
                $approvedPercentage = $monthData->activity_count > 0 
                        ? round(($monthData->approved_count / $monthData->activity_count) * 100)
                        : 0;
                @endphp

<div class=" ">
            <!-- Encabezado del mes con barra de progreso -->
            <div class="  px-6 py-4  bg-blue-200 rounded-xl overflow-hidden ">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-800">
                        {{ $monthName }} {{ $year }}
                    </h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm font-medium text-gray-600">
                            {{ count($activitiesForMonth) }} de {{ $monthData->activity_count }} actividades
                        </span>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                  {{ $completionPercentage == 100 ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $approvedPercentage }}%
                        </span>
                    </div>
                </div>
                
                <!-- Barra de progreso -->
                  

                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                    <div class="h-2 rounded-full {{ $approvedPercentage == 100 ? 'bg-green-600' : 'bg-blue-600' }}" 
                        style="width: {{ $approvedPercentage }}%"></div>
                </div>
                <span class="text-sm font-medium text-gray-600">
                 {{ $monthData->approved_count }} de {{ $monthData->activity_count }} aprobadas
                  ({{ $approvedPercentage }}%)
                </span>
            
               @if(!empty($activitiesForMonth))
                <!-- Tabla de actividades -->
                <div class="overflow-x-auto w-full">
                    <table  class="table-fixed min-w-full divide-y divide-gray-200 " class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tarea
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Responsable
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fecha Prevista
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fecha Estimada
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Estado
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 ">
                            @foreach($activitiesForMonth as $activity)
                                <tr class="hover:bg-gray-50">

                                      <td class="px-6 py-4 whitespace-nowrap  w-[300px] max-w-[300px]">
                                            <a  href='{{ route('admin.activities.show', $activity) }}'>
                                          <div class="text-sm font-medium truncate text-gray-900">  {{ $activity->task ?? 'Actividad sin título' }}
                                          </div>
                                        </a>
                                      </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $activity->workplan->user->name ?? 'Sin asignar' }}</div>
                                                <div class="text-sm text-gray-500">{{ $activity->workplan->user->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ $activity->start_date ? $activity->start_date->format('d/m/Y') : '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ $activity->estimated_date ? $activity->estimated_date->format('d/m/Y') : '-' }}
                                        </div>
                                        @if($activity->estimated_date && $activity->estimated_date->isPast() && !$activity->completion_date)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                               Incumplido
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($activity->status === 'APPROVED')
                                         <div class="text-xs text-gray-500 mt-1">
                                                 <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-gray-600">
                                                finalizado
                                               </span>
                                               <div> {{ $activity->completion_date->format('d/m/Y') }}</div>
                                            </div>   
                                             @elseif($activity->completion_date )
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Completado</span>    
                                                    @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    En proceso</span>
        
                                                @endif
                                            </td>
                                   
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No hay actividades registradas</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        No se encontraron actividades para {{ $monthName }} de {{ $year }}.
                    </p>
                    <div class="mt-6">
                        <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Agregar actividad
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endforeach

    <!-- Paginación inferior -->
    <div class="mt-6 flex justify-between items-center">
        <div>
            {{ $paginatedMonths->links('pagination::tailwind') }}
        </div>
    </div>
</div>
   
</main>
 



</x-layouts.app>