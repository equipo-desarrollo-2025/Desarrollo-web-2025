<x-layouts.app>
    <!-- Encabezado y breadcrumbs -->
    <div class="flex justify-between items-center px-4">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item :href="Route('dashboard')">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="Route('admin.workplans.index')">Planes De Trabajo</flux:breadcrumbs.item>
            <flux:breadcrumbs.item :href="Route('admin.workplans.edit',$activity->workPlan)">Actividades</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Actividad</flux:breadcrumbs.item>
        </flux:breadcrumbs>
    </div>

    <!-- Tarjeta de información principal -->
    <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-700 dark:to-gray-600 p-6 rounded-lg border border-gray-200 dark:border-gray-700">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $activity->task }}</h1>
                <div class="mt-2 flex items-center">
                    @if ($activity->estimated_date <= now() && $activity->status === 'UNDER_REVIEW')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                            Incumplida
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                        {{
                            [
                                'UNDER_REVIEW' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
                                'DRAFT' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                'FINISHED' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200',
                                'APPROVED' => 'bg-purple-100 text-gray-800 dark:bg-blue-900 dark:text-purple-200'
                            ][$activity->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                        }}">
                            {{
                            match($activity->status) {
                                'UNDER_REVIEW' => 'En proceso',
                                'FINISHED' => 'Completado',
                                'DRAFT' => 'Borrador',
                                'APPROVED' => 'Finalizado',
                                default => str_replace('_', ' ', $activity->status)
                            }
                        }}
                        </span>
                    @endif
                    <span class="ml-3 text-sm text-gray-500 dark:text-gray-400">
                        {{ $activity->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>

            @can('create activities')
                <div class="flex space-x-2">
                    @if($activity->status == 'UNDER_REVIEW' && $activity->workPlan->status != 'finished')
                    <form action="{{ route('admin.activities.finish', $activity) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm">
                            Marcar como completado
                        </button>
                    </form>
                    @endif

                    @if($activity->status == 'DRAFT' && $activity->workPlan->status != 'finished')
                    <form action="{{ route('admin.activities.finish', $activity) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm">
                           Enviar
                        </button>
                    </form>
                    @endif
                </div>
            @endcan

            @can('view all activities')
                <div class="flex space-x-2">
                    @if($activity->status != 'APPROVED')
                    <form action="{{ route('admin.activities.finish', $activity) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition text-sm">
                            finalizar
                        </button>
                    </form>
                    @endif
                </div>
            @endcan
        </div>
    </div>

    <!-- Contenido principal en dos columnas -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-4">
        <!-- Columna izquierda - Información de la actividad -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <!-- Primera fila - Articulación (izq), Indicador (centro), Involucrados (der) -->
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Articulación (Izquierda) -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex-1">
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Tipo de Articulación</h3>
                        <div class="flex flex-wrap gap-2">
                            @if($activity->pa_articulation)
                            <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm dark:bg-purple-900 dark:text-purple-200">Plan de Acción</span>
                            @endif
                            @if($activity->pmpa_articulation)
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm dark:bg-indigo-900 dark:text-indigo-200">Plan de Mejoramiento Programas de Acción </span>
                            @endif
                            @if($activity->pma_articulation)
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm dark:bg-blue-900 dark:text-blue-200">Plan de Mejoramiento Academico</span>
                            @endif
                            @if($activity->lc_articulation)
                            <span class="px-3 py-1 bg-teal-100 text-teal-800 rounded-full text-sm dark:bg-teal-900 dark:text-teal-200">Lineamientos de Calidad</span>
                            @endif
                            @if($activity->other_articulation)
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm dark:bg-gray-700 dark:text-gray-200">Otro</span>
                            @endif
                        </div>
                        @if($activity->articulation_description)
                        <p class="mt-2 text-gray-600 dark:text-gray-400">{{ $activity->articulation_description }}</p>
                        @endif
                    </div>

                    <!-- Indicador (Centro) -->
                    @if($activity->indicator)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex-1">
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">Indicador</h3>
                        <p class="text-gray-600 dark:text-gray-400">{{ $activity->indicator }}</p>
                    </div>
                    @endif

                    <!-- Involucrados (Derecha) -->
                    @if($activity->stakeholders)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex-1">
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">Involucrados</h3>
                        <p class="text-gray-600 dark:text-gray-400">{{ $activity->stakeholders }}</p>
                    </div>
                    @endif
                </div>

                <!-- Segunda fila - Meta (ancho completo) -->
                @if($activity->goal)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 mt-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">Meta</h3>
                    <p class="text-gray-600 dark:text-gray-400">{{ $activity->goal }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Columna derecha - Evidencias -->
        <div class="space-y-4">
            <!-- Tarjeta de evidencias existentes -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border border-gray-200 dark:border-gray-700">
                <div class="p-2 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Evidencias</h3>
                </div>

                <div class="p-4" style="max-height: 160px; overflow-y: auto;">
                    @if(!empty($activity->evidences))
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($activity->evidence_urls as $evidence)
                        <div class="border rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                            <div class="p-3 flex items-start">
                                <div class="flex-shrink-0 mr-3 text-2xl">
                                    @switch($evidence['type'])
                                    @case('image')<i class="fas fa-file-image text-orange-200"></i>@break
                                    @case('pdf')<i class="fas fa-file-pdf text-red-500"></i>@break
                                    @case('word')<i class="fas fa-file-word text-blue-500"></i>@break
                                    @case('excel')<i class="fas fa-file-excel text-green-500"></i>@break
                                    @default<i class="fas fa-file text-gray-500"></i>
                                    @endswitch
                                </div>
                                <div class="flex-1 min-w-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate" title="{{ $evidence['name'] }}">
                                        {{ $evidence['name'] }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        @switch($evidence['type'])
                                        @case('image') Imagen @break
                                        @case('pdf') Documento PDF @break
                                        @case('word') Documento Word @break
                                        @case('excel') Hoja de cálculo @break
                                        @default Archivo
                                        @endswitch
                                    </p>

                                    <div class="btn-group btn-group-sm mt-2">
                                        <a href="{{ $evidence['url'] }}" target="_blank"
                                            class="px-3 py-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 dark:bg-blue-900 dark:text-blue-200 dark:hover:bg-blue-800">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ $evidence['url'] }}" download
                                            class="px-3 py-1 text-xs font-medium rounded bg-green-50 text-green-700 hover:bg-green-100 dark:bg-green-900 dark:text-green-200 dark:hover:bg-green-800 ml-1">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        @can('create activities')
                                        @if($activity->status != 'APPROVED' && $activity->status != 'FINISHED' && $activity->workPlan->status != 'finished')
                                        <button class="px-3 py-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 dark:bg-red-900 dark:text-red-200 dark:hover:bg-red-800 ml-1 delete-evidence"
                                            data-url="{{ route('activities.delete_evidence', [$activity->id, $loop->index]) }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endif
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-info-circle text-gray-400 text-2xl mb-2"></i>
                        <p class="text-gray-500 dark:text-gray-400">No hay evidencias subidas para esta actividad</p>
                    </div>
                    @endif
                </div>

                @can('create activities')
                @if($activity->status != 'APPROVED' && $activity->status != 'FINISHED' && $activity->workPlan->status != 'finished')
                <!-- Formulario para subir nuevas evidencias -->
                <div class="mt-4">
                    <form action="{{ route('activities.upload', $activity->id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        <div class="mb-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Archivos</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                <div class="text-center">
                                    <!-- Mostrar solo el cuadro completo si no hay archivos seleccionados -->
                                    <div id="uploadBox" class="{{ !empty($activity->evidences) ? 'hidden' : '' }}">
                                        <svg class="mx-auto h-8 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>

                                        <label for="evidences" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300 focus-within:outline-none">
                                            <span>Subir archivos</span>
                                            <input id="evidences" name="evidences[]" type="file" multiple class="sr-only" onchange="handleFileSelection(this)">
                                        </label>

                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            Formatos: PDF, Word, Excel, JPG, PNG (Máx. 2MB cada uno)
                                        </p>
                                    </div>

                                    <!-- Mostrar solo los nombres de archivos si hay algo -->
                                    <div id="fileNamesContainer" class="{{ empty($activity->evidences) ? 'hidden' : '' }}">
                                        <div id="fileNames" class="mt-2 text-sm text-gray-700 dark:text-gray-300"></div>
                                        <button type="button" onclick="resetFileInput()" class="mt-2 text-sm text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300">
                                            Cambiar archivos
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-4 flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-upload mr-2"></i>
                            {{ !empty($activity->evidences) ? 'Actualizar evidencias' : 'Subir evidencias' }}
                        </button>
                    </form>
                </div>
                @endif
                @endcan
            </div>
        </div>
    </div>

    <!-- Fechas y pie de página -->
    <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
            <div class="mb-3 sm:mb-0">
                <p class="text-sm text-gray-500 dark:text-gray-400"><span class="font-medium">Creado:</span> {{ $activity->created_at->format('d/m/Y H:i') }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400"><span class="font-medium">Actualizado:</span> {{ $activity->updated_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="text-right">
                @if($activity->start_date)
                <p class="text-sm text-gray-500 dark:text-gray-400"><span class="font-medium">Fecha inicio:</span> {{ $activity->start_date->format('d/m/Y') }}</p>
                @endif
                @if($activity->estimated_date)
                <p class="text-sm text-gray-500 dark:text-gray-400"><span class="font-medium">Fecha estimada:</span> {{ $activity->estimated_date->format('d/m/Y') }}</p>
                @endif

                <div class="mt-2 space-x-2">
                    @can('view all activities')
                    @if ($activity->estimated_date <= now() || $activity->status === 'FINISHED')
                    <!-- Botón para abrir el modal -->
                    <button type="button"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition text-sm"
                        data-modal-toggle="editDatesModal">
                        Asignar Fechas
                    </button>
                    @endif
                    @endcan

                    @can('create activities')
                    <!-- Botón para abrir el modal de cambio de fecha -->
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition text-sm" data-modal-toggle="DatesModal">
                        <i class="fas fa-calendar-alt mr-2"></i> Cambio de Fecha
                    </button>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Cambio de Fecha -->
    <div id="DatesModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <!-- Fondo oscuro con efecto blur -->
        <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" aria-hidden="true"></div>

        <!-- Contenido del modal - Contenedor principal centrado -->
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl overflow-hidden w-full max-w-md mx-auto border border-gray-200 dark:border-gray-700">
                <form action="{{ route('activities.request-date-change', $activity->id) }}" method="POST">
                    @csrf
                    <!-- Encabezado -->
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <i class="fas fa-calendar-edit mr-2"></i>
                            Cambio de Fecha
                        </h3>
                    </div>
                    
                    <!-- Cuerpo del modal -->
                    <div class="p-6 space-y-4">
                        <!-- Fecha actual -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fecha Estimada</label>
                            <div class="flex items-center bg-gray-50 dark:bg-gray-700 rounded px-3 py-2 text-gray-600 dark:text-gray-300">
                                <i class="far fa-calendar mr-2 text-blue-500"></i>
                                <span>{{ $activity->estimated_date ? $activity->estimated_date->format('d/m/Y') : 'Sin fecha definida' }}</span>
                            </div>
                        </div>
                        
                        <!-- Nueva fecha -->
                        <div>
                            <label for="new_due_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nueva Fecha *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-plus text-blue-500"></i>
                                </div>
                                <input type="date" name="new_due_date" id="new_due_date" 
                                       class="pl-10 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                       required min="{{ now()->format('Y-m-d') }}">
                            </div>
                        </div>
                        
                        <!-- Motivo -->
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Motivo *</label>
                            <textarea name="reason" id="reason" rows="3" 
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                      placeholder="Explica el motivo del cambio..." required maxlength="250"></textarea>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400 text-right"><span id="charCount">0</span>/250 caracteres</p>
                        </div>
                    </div>
                    
                    <!-- Pie del modal -->
                    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-3 flex justify-end space-x-3">
                        <button type="button" class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-md transition" data-modal-toggle="DatesModal">
                            Cancelar
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition flex items-center">
                            <i class="fas fa-paper-plane mr-2"></i> Enviar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Edición de Fechas -->
    <div id="editDatesModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <!-- Fondo oscuro con efecto blur -->
        <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" aria-hidden="true"></div>

        <!-- Contenido del modal - Contenedor principal centrado -->
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl overflow-hidden w-full max-w-md mx-auto border border-gray-200 dark:border-gray-700">
                <!-- Encabezado con degradado -->
                <div class="bg-gradient-to-r from-blue-400 to-blue-600 dark:from-blue-700 dark:to-blue-800 p-6">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Asignar Nueva Fecha
                    </h3>
                </div>
                
                <!-- Formulario -->
                <form action="{{ route('admin.activities.update_dates', $activity->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="p-6 space-y-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Fecha Prevista
                            </label>
                            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $activity->start_date ? $activity->start_date->format('Y-m-d') : '') }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200">
                            @error('start_date')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="estimated_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Fecha Estimada
                            </label>
                            <input type="date" id="estimated_date" name="estimated_date" value="{{ old('estimated_date', $activity->estimated_date ? $activity->estimated_date->format('Y-m-d') : '') }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200">
                            @error('estimated_date')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Footer del modal -->
                    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 flex justify-end space-x-3">
                        <button type="button" data-modal-toggle="editDatesModal"
                            class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-md transition">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Función para manejar la selección de archivos
        function handleFileSelection(input) {
            const uploadBox = document.getElementById('uploadBox');
            const fileNamesContainer = document.getElementById('fileNamesContainer');
            const fileNames = document.getElementById('fileNames');

            if (input.files.length > 0) {
                // Ocultar cuadro de subida y mostrar nombres
                uploadBox.classList.add('hidden');
                fileNamesContainer.classList.remove('hidden');

                // Mostrar nombres de archivos seleccionados
                let fileList = '<ul class="list-disc pl-5 space-y-1 text-left">';
                for (let i = 0; i < input.files.length; i++) {
                    fileList += `<li>${input.files[i].name}</li>`;
                }
                fileList += '</ul>';
                fileNames.innerHTML = fileList;
            } else {
                // Si no hay archivos, mostrar cuadro de subida
                uploadBox.classList.remove('hidden');
                fileNamesContainer.classList.add('hidden');
            }
        }

        // Función para resetear el input de archivos
        function resetFileInput() {
            const fileInput = document.getElementById('evidences');
            fileInput.value = '';
            handleFileSelection(fileInput);
        }

        // Manejar eliminación de evidencias
        document.querySelectorAll('.delete-evidence').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                if (confirm('¿Estás seguro de eliminar esta evidencia?')) {
                    const cardContainer = this.closest('.border.rounded-lg');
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
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                }
            });
        });

        // Manejar modales
        document.addEventListener('DOMContentLoaded', function() {
            // Abrir/cerrar modales
            const modalToggleButtons = document.querySelectorAll('[data-modal-toggle]');
            
            modalToggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const modalId = this.getAttribute('data-modal-toggle');
                    const modal = document.getElementById(modalId);
                    modal.classList.toggle('hidden');
                });
            });

            // Cerrar modales al hacer clic fuera
            document.querySelectorAll('.fixed.inset-0').forEach(modal => {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                    }
                });
            });

            // Cerrar modales con escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.fixed.inset-0').forEach(modal => {
                        if (!modal.classList.contains('hidden')) {
                            modal.classList.add('hidden');
                        }
                    });
                }
            });

            // Contador de caracteres para el motivo de cambio de fecha
            const reasonTextarea = document.getElementById('reason');
            const charCount = document.getElementById('charCount');
            
            if (reasonTextarea && charCount) {
                reasonTextarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length;
                });
            }
        });
    </script>
</x-layouts.app>