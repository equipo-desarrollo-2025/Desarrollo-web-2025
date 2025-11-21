<x-layouts.app> 
<script src="//unpkg.com/alpinejs" defer></script>
<!-- Incluye Alpine.js para interactividad -->



  <main class="px-6 py-4 rounded-lg  border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
   
<div id="accordion-flush" data-accordion="collapse" class="px-4" >
  <h2 id="accordion-flush-heading-1">
    <button type="button" class="flex items-center justify-between w-full py-5 font-medium rtl:text-right text-gray-500 border-b border-gray-200 dark:border-gray-700 dark:text-gray-400 gap-3" data-accordion-target="#accordion-flush-body-1" aria-expanded="false" aria-controls="accordion-flush-body-1 mb-4">
      <span>Filtrar</span>
      <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5 5 1 1 5"/>
      </svg>
    </button>
  </h2>

<div id="accordion-flush-body-1" class="hidden" aria-labelledby="accordion-flush-heading-1">
    <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
            <!-- Filtros -->
            <div class=" bg-white p-4 mb-4 border border-gray-200 rounded-lg shadow-sm">
                <form method="GET" action="{{ route('admin.workplans.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Filtro por Dependencia -->
                    @can('view all work_plans')

                    <div>
                        <label for="dependency" class="block text-sm font-medium text-gray-700 mb-1">Dependencia</label>
                        <select id="dependency" name="dependency" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Todas las dependencias</option>
                            @foreach($dependencies as $dependency)
                                <option value="{{ $dependency->id }}" {{ request('dependency') == $dependency->id ? 'selected' : '' }}>
                                    {{ $dependency->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
  
@endcan
                    

                    <!-- Filtro por Estado -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                        <select id="status" name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Todos los estados</option>
                             <option value="process" {{ request('status') == 'process' ? 'selected' : '' }}>En progreso</option>
                            <option value="finished" {{ request('status') == 'finished' ? 'selected' : '' }}>Finalizado</option>
                        
                        </select>
                    </div>

                    <!-- Filtro por Año -->
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                        <select id="year" name="year" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Todos los años</option>
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Botones -->
                    <div class="md:col-span-4 flex justify-end space-x-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-filter mr-2"></i>Filtrar
                        </button>
                        <a href="{{ route('admin.workplans.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-500">
                            <i class="fas fa-times mr-2"></i>Limpiar
                        </a>
                    </div>
                </form>
            </div>   
    </div>
  </div>
</div>

@foreach ($workplans as $workplan)
   
@endforeach

<div class=" py-4 px-6 border-b border-gray-200 flex justify-between items-center">
    <h2 class="text-xl font-semibold text-gray-800">Planes de trabajo</h2>
    @can('view all work_plans')
        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
            Vista de administrador
        </span>
    @else
        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
            Mis planes de trabajo
        </span>
    @endcan
</div>

<div class="relative overflow-x-auto  shadow-md sm:rounded-lg ">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Funcionario
                </th>
                <th scope="col" class="px-6 py-3">
                    <div class="flex items-center">
                        
                        <a href="#"><svg class="w-3 h-3 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8.574 11.024h6.852a2.075 2.075 0 0 0 1.847-1.086 1.9 1.9 0 0 0-.11-1.986L13.736 2.9a2.122 2.122 0 0 0-3.472 0L6.837 7.952a1.9 1.9 0 0 0-.11 1.986 2.074 2.074 0 0 0 1.847 1.086Zm6.852 1.952H8.574a2.072 2.072 0 0 0-1.847 1.087 1.9 1.9 0 0 0 .11 1.985l3.426 5.05a2.123 2.123 0 0 0 3.472 0l3.427-5.05a1.9 1.9 0 0 0 .11-1.985 2.074 2.074 0 0 0-1.846-1.087Z"/>
                        </svg></a>
                    </div>
                </th>
                <th scope="col" class="px-6 py-3">
                    <div class="flex items-center">
                        Estado
                        <a href="#"><svg class="w-3 h-3 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8.574 11.024h6.852a2.075 2.075 0 0 0 1.847-1.086 1.9 1.9 0 0 0-.11-1.986L13.736 2.9a2.122 2.122 0 0 0-3.472 0L6.837 7.952a1.9 1.9 0 0 0-.11 1.986 2.074 2.074 0 0 0 1.847 1.086Zm6.852 1.952H8.574a2.072 2.072 0 0 0-1.847 1.087 1.9 1.9 0 0 0 .11 1.985l3.426 5.05a2.123 2.123 0 0 0 3.472 0l3.427-5.05a1.9 1.9 0 0 0 .11-1.985 2.074 2.074 0 0 0-1.846-1.087Z"/>
                        </svg></a>
                    </div>
                </th>
                <th scope="col" class="px-6 py-3">
                    <div class="flex items-center">
                        Fecha
                        <a href="#"><svg class="w-3 h-3 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8.574 11.024h6.852a2.075 2.075 0 0 0 1.847-1.086 1.9 1.9 0 0 0-.11-1.986L13.736 2.9a2.122 2.122 0 0 0-3.472 0L6.837 7.952a1.9 1.9 0 0 0-.11 1.986 2.074 2.074 0 0 0 1.847 1.086Zm6.852 1.952H8.574a2.072 2.072 0 0 0-1.847 1.087 1.9 1.9 0 0 0 .11 1.985l3.426 5.05a2.123 2.123 0 0 0 3.472 0l3.427-5.05a1.9 1.9 0 0 0 .11-1.985 2.074 2.074 0 0 0-1.846-1.087Z"/>
                        </svg></a>
                    </div>
                </th>
                <th scope="col" class="px-6 py-3">
                    <div class="flex items-center">
                        Dependencia
                        <a href="#"><svg class="w-3 h-3 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8.574 11.024h6.852a2.075 2.075 0 0 0 1.847-1.086 1.9 1.9 0 0 0-.11-1.986L13.736 2.9a2.122 2.122 0 0 0-3.472 0L6.837 7.952a1.9 1.9 0 0 0-.11 1.986 2.074 2.074 0 0 0 1.847 1.086Zm6.852 1.952H8.574a2.072 2.072 0 0 0-1.847 1.087 1.9 1.9 0 0 0 .11 1.985l3.426 5.05a2.123 2.123 0 0 0 3.472 0l3.427-5.05a1.9 1.9 0 0 0 .11-1.985 2.074 2.074 0 0 0-1.846-1.087Z"/>
                        </svg></a>
                    </div> 
                     
                </th> 
                <th>
                    <div class="flex items-center">
                        procentaje
                        <a href="#"><svg class="w-3 h-3 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8.574 11.024h6.852a2.075 2.075 0 0 0 1.847-1.086 1.9 1.9 0 0 0-.11-1.986L13.736 2.9a2.122 2.122 0 0 0-3.472 0L6.837 7.952a1.9 1.9 0 0 0-.11 1.986 2.074 2.074 0 0 0 1.847 1.086Zm6.852 1.952H8.574a2.072 2.072 0 0 0-1.847 1.087 1.9 1.9 0 0 0 .11 1.985l3.426 5.05a2.123 2.123 0 0 0 3.472 0l3.427-5.05a1.9 1.9 0 0 0 .11-1.985 2.074 2.074 0 0 0-1.846-1.087Z"/>
                        </svg></a>
                    </div> 
                </th>   
                <th scope="col" class="px-6 py-3">
                    <div class="flex items-center">
                        
                    </div>  
                </th>    
                 <th scope="col" class="px-6 py-3">
                    <div class="flex items-center">
                        excel
                    </div>  
                </th>  
            </tr>
        </thead>

        <tbody>
            @forelse ($workplans as $workplan)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 clickable-row" onclick="window.location='{{ route('admin.workplans.edit', $workplan) }}'"> 
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                      {{ $workplan->user?->name ?? 'No user assigned' }}
                        @if($workplan->user_id == auth()->id())
                            <span class="ml-2 bg-green-100 text-green-800 text-xs font-medium px-1.5 py-0.5 rounded">Tuyo</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        {{ $workplan->quarter }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                            @if($workplan->status == 'finished') bg-blue-100 text-gray-600
                            @elseif($workplan->status == 'process') bg-yellow-100 text-yellow-800
                            @elseif($workplan->status == 'rechazado') bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($workplan->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        {{ $workplan->created_at->format('d/m/Y')  }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $workplan->dependency->name }}
                    </td>
                    
                     <td class="px-6 py-4">
                         @php
                            $approvedPercentage = ($workplan->filtered_activities_count > 0) 
                                ? round(($workplan->approved_count / $workplan->filtered_activities_count) * 100) 
                                : 0;
                        @endphp                        
                        <div>{{ $approvedPercentage }}%   </div>
                            ({{ $workplan->approved_count }}/{{ $workplan->filtered_activities_count }})                       
                     </td>
                
                 <td> 
                 </div>
                 
                 <!-- para marcar como finalizado -->
                  @can('view all work_plans')
                    @if($workplan->status != 'finished')
                        <form method="POST" action="{{ route('admin.workplans.finish', $workplan) }}" class="inline">
                            @csrf
                            @method('PATCH') <!--  -->
                            <button type="submit" 
                                    class="px-3 py-1 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700">
                                finalizadar
                            </button>
                        </form>
                    @else
                   
                        <span class="px-3 py-1 text-sm font-medium text-white bg-gray-500 rounded-md">
                            Finalizado
                        </span>
                        @endif
                        @endcan
                </td>   
                <td class="px-6 py-4">
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
               <a  href="{{ route('workplans.export-activities', $workplan->id) }}" > Exportar</a>
            
            </button>
        </td>   
                </tr>
                
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        No se encontraron planes de trabajo
                    </td>
                </tr>
                 
            @endforelse
        </tbody>
    </table>    
</div>

<div class="px-6 py-4 border-t border-gray-200">
    {{ $workplans->links() }}
</div>

 </main>
<script>
    function confirmFinish(workplanId) {
        if (confirm('¿Estás seguro de marcar este plan como finalizado?')) {
            // Enviar petición PATCH al endpoint
            fetch(`/admin/workplans/${workplanId}/finish`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    location.reload(); // Recargar para ver cambios
                }
            });
        }
    }
</script>



















<!-- Incluye Font Awesome para los iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Incluye Alpine.js para interactividad -->
<script src="//unpkg.com/alpinejs" defer></script>

    
</x-layouts.app>
