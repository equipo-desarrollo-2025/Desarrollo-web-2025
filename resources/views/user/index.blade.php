<x-layouts.app>
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar izquierdo (30% ancho) -->
        <div class="w-full lg:w-1/3 space-y-6">
            <!-- Card Crear Actividad -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-plus-circle mr-2 text-blue-500"></i>
                        Nueva Actividad
                    </h3>
                    <form action="{{ route('activities.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="work_plan_id" value="{{ $workPlan->id }}">
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Tarea</label>
                            <textarea name="task" rows="3" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 mb-2">Fecha Inicio</label>
                                <input type="date" name="start_date" class="w-full px-3 py-2 border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-gray-700 mb-2">Fecha Estimada</label>
                                <input type="date" name="estimated_date" class="w-full px-3 py-2 border rounded-lg">
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition duration-200">
                            Crear Actividad
                        </button>
                    </form>
                </div>
            </div>

            <!-- Card Subir Evidencia -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-cloud-upload-alt mr-2 text-green-500"></i>
                        Subir Evidencia Global
                    </h3>
                    <form action="{{ route('work-plans.upload-evidence', $workPlan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Archivo</label>
                            <input type="file" name="evidence" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg transition duration-200">
                            Subir Evidencia
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contenido principal (70% ancho) -->
        <div class="w-full lg:w-2/3">
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6 border-b">
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-tasks mr-2 text-blue-500"></i>
                        Actividades en Revisión - {{ $workPlan->year }} Q{{ $workPlan->quarter }}
                    </h2>
                    <p class="text-gray-600 mt-1">Plan de Trabajo: {{ $workPlan->dependency->name }}</p>
                </div>

                <!-- Listado de Actividades -->
                <div class="divide-y divide-gray-200">
                    @forelse ($activities as $activity)
                        <div class="p-6 hover:bg-gray-50 transition duration-150">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $activity->task }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ $activity->start_date?->format('d/m/Y') }} - 
                                        {{ $activity->estimated_date?->format('d/m/Y') }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                                    EN REVISIÓN
                                </span>
                            </div>
                            
                            <div class="mt-4 grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600"><strong>Indicador:</strong> {{ $activity->indicator ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-600 mt-1"><strong>Recursos:</strong> {{ $activity->resources ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600"><strong>Articulación:</strong> 
                                        @if($activity->pa_articulation) PA @endif
                                        @if($activity->pmpa_articulation) PMPA @endif
                                        @if($activity->pma_articulation) PMA @endif
                                        @if($activity->lc_articulation) LC @endif
                                        @if($activity->other_articulation) Otros @endif
                                    </p>
                                </div>
                            </div>
                            
                            <div class="mt-4 flex justify-end space-x-3">
                                <a href="{{ route('activities.edit', $activity) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    <i class="fas fa-edit mr-1"></i> Editar
                                </a>
                                <form action="{{ route('activities.approve', $activity) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800 text-sm font-medium">
                                        <i class="fas fa-check mr-1"></i> Aprobar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-3"></i>
                            <p>No hay actividades en revisión</p>
                        </div>
                    @endforelse
                </div>

                <!-- Paginación -->
                @if($activities->hasPages())
                    <div class="p-4 border-t">
                        {{ $activities->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</x-layouts.app>