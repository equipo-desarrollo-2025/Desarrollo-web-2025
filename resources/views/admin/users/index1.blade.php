<x-layouts.app> 

    <!-- Breadcrumbs mejorados -->
<div class="px-4 py-2 bg-gray-50 rounded-lg">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800">
                    <svg class="w-3 h-3 mr-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-3 h-3 mx-1 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Usuarios</span>
                </div>
            </li>
        </ol>
    </nav>
</div>

<!-- Contenedor principal -->
<div class="container mx-auto px-4 py-6">
    <!-- Card contenedora -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header con título y acciones -->
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Gestión de Usuarios
                </h2>
                
                <div class="mt-4 md:mt-0 flex flex-col sm:flex-row gap-3">
                    <!-- Buscador -->
                    <div class="relative w-full sm:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="live-search"
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                            placeholder="Buscar usuarios..."
                            autocomplete="off">
                        <button id="search-clear" class="absolute inset-y-0 right-0 pr-3 flex items-center hidden">
                            <svg class="h-4 w-4 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Botón Nuevo Usuario -->
                    <button 
                        data-modal-target="crud-modal" 
                        data-modal-toggle="crud-modal"
                        class="flex items-center justify-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-md transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Nuevo Usuario
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Tabla de usuarios -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Usuario
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Email
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Rol
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- Columna Usuario -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-medium">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Columna Email -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $user->email }}</div>
                        </td>
                        
                        <!-- Columna Rol -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $roleNames = [
                                    'servant' => 'Funcionario',                          
                                    'manager' => 'Administrador',
                                ];
                                $roleName = $user->roles->first()->name ?? 'user';
                                $displayName = $roleNames[$roleName] ?? ucfirst($roleName);
                                
                                $roleColors = [
                                    'servant' => 'bg-blue-100 text-blue-800',                         
                                    'manager' => 'bg-purple-100 text-purple-800'
                                ];
                                $colorClass = $roleColors[$roleName] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $colorClass }}">
                                {{ $displayName }}
                            </span>
                        </td>
                        
                        <!-- Columna Estado -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $latestWorkplan = $user->workPlans()->latest()->first();
                                $isActive = $latestWorkplan && $latestWorkplan->status === 'process';
                            @endphp
                            
                            <div x-data="{ 
                                isActive: {{ $isActive ? 'true' : 'false' }},
                                showAssignForm: false,
                                loading: false,
                                newWorkplanYear: new Date().getFullYear()
                            }" class="flex items-center space-x-2">
                                
                                <!-- Estado -->
                                @if($latestWorkplan)
                                    <form method="POST" action="{{ route('admin.workplans.finish', $latestWorkplan) }}" x-ref="statusForm">
                                        @csrf
                                        @method('PATCH')
                                        <button 
                                            type="button"
                                            @click="isActive = !isActive; loading = true; $refs.statusForm.submit()"
                                            :class="{
                                                'bg-green-100 text-green-800': isActive,
                                                'bg-gray-100 text-gray-800': !isActive,
                                                'opacity-50 cursor-not-allowed': loading
                                            }"
                                            class="px-3 py-1 text-xs leading-5 font-semibold rounded-full transition-colors duration-200 flex items-center"
                                            :disabled="loading">
                                            
                                            <span x-text="isActive ? 'Activo' : 'Inactivo'"></span>
                                            <svg x-show="loading" class="animate-spin ml-1 h-3 w-3 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="px-3 py-1 text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Sin WorkPlan
                                    </span>
                                @endif
                                
                                <!-- Botón para asignar -->
                                <button x-show="!isActive && !showAssignForm"
                                    @click="showAssignForm = true"
                                    class="px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Asignar
                                </button>
                                
                                <!-- Modal para asignar WorkPlan -->
                                <div x-show="showAssignForm" 
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0"
                                    x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0"
                                    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" 
                                    style="display: none;">
                                    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md" @click.away="showAssignForm = false">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Asignar nuevo WorkPlan</h3>
                                        
                                        <form method="POST" action="{{ route('admin.workplans.store') }}" @submit.prevent="
                                            loading = true;
                                            $el.submit();
                                        ">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                                            <input type="hidden" name="status" value="process">
                                            
                                            <div class="space-y-4">
                                                <div>
                                                    <label for="dependency_id" class="block text-sm font-medium text-gray-700 mb-1">Dependencia</label>
                                                    <select id="dependency_id" name="dependency_id" required
                                                            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                        <option value="">Seleccione una dependencia</option>
                                                        @foreach($dependencies as $dependency)
                                                            <option value="{{ $dependency->id }}">{{ $dependency->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Año</label>
                                                        <select id="year" name="year"
                                                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                            @for($i = date('Y'); $i <= date('Y') + 2; $i++)
                                                                <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    
                                                    <div>
                                                        <label for="quarter" class="block text-sm font-medium text-gray-700 mb-1">Trimestre</label>
                                                        <select id="quarter" name="quarter" required
                                                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                            @php
                                                                $currentQuarter = now()->quarter;
                                                                $quarterMap = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
                                                            @endphp
                                                            @foreach($quarterMap as $num => $roman)
                                                                <option value="{{ $roman }}" {{ $currentQuarter == $num ? 'selected' : '' }}>
                                                                    {{ $num }}er Trimestre ({{ $roman }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mt-6 flex justify-end space-x-3">
                                                <button type="button" @click="showAssignForm = false"
                                                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                                                    Cancelar
                                                </button>
                                                <button type="submit"
                                                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center"
                                                        :disabled="loading">
                                                    <svg x-show="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                    <span x-text="loading ? 'Procesando...' : 'Asignar'"></span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Columna Acciones -->
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex justify-end space-x-2">
                                <!-- Botón Editar -->
                                <a href="{{ route('admin.users.edit', $user) }}" 
                                   class="text-blue-600 hover:text-blue-900 p-1.5 rounded-lg hover:bg-blue-50 transition-colors"
                                   title="Editar usuario">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                
                                <!-- Botón Eliminar -->
                                <form action="{{ route('admin.users.destroy', $user) }}" 
                                      method="POST"
                                      class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-900 p-1.5 rounded-lg hover:bg-red-50 transition-colors"
                                            @if($user->id === auth()->id()) disabled title="No puedes eliminarte a ti mismo" @endif
                                            onclick="return confirm('¿Estás seguro de eliminar este usuario?\nEsta acción no se puede deshacer.')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Paginación -->
      
    </div>
</div>

<!-- Modal para crear usuario (mejorado) -->
<div id="crud-modal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Fondo del modal -->
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75 backdrop-filter backdrop-blur-sm"></div>
        </div>
        
        <!-- Contenido del modal -->
        <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                <h3 class="text-lg font-semibold text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Nuevo Usuario
                </h3>
            </div>
            
            <!-- Formulario -->
            <form class="p-6" action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <!-- Nombre -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nombre completo</label>
                        <input type="text" name="name" id="name" 
                               class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               placeholder="Ej. Juan Pérez" required>
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
                        <input type="email" name="email" id="email" 
                               class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               placeholder="ejemplo@dominio.com" required>
                    </div>
                    
                    <!-- Contraseña -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                        <input type="password" name="password" id="password" 
                               class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                               placeholder="••••••••" required>
                    </div>
                    
                    <!-- Rol -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
                        <select id="role" name="role" 
                                class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                            <option value="" disabled selected>Seleccione un rol</option>
                            @foreach($roles as $role)
                                @unless($role->name == 'super-admin')
                                    <option value="{{ $role->id }}">
                                        @php
                                            $roleNames = [
                                                'servant' => 'Funcionario',                          
                                                'manager' => 'Administrador',
                                            ];
                                            echo $roleNames[$role->name] ?? ucfirst(str_replace('-', ' ', $role->name));
                                        @endphp
                                    </option>
                                @endunless
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Dependencia -->
                    <div>
                        <label for="dependency_id" class="block text-sm font-medium text-gray-700 mb-1">Dependencia</label>
                        <select name="dependency_id" id="dependency_id" 
                                class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            @foreach($dependencies as $dependency)
                                <option value="{{ $dependency->id }}">{{ $dependency->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Crear plan de trabajo -->
                    <div class="pt-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Opciones adicionales</label>
                        <div class="flex items-center">
                            <input id="create_workplan" name="create_workplan" type="checkbox" checked
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="create_workplan" class="ml-2 block text-sm text-gray-700">
                                Crear plan de trabajo automáticamente
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Footer del modal -->
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" 
                            class="inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            onclick="closeModal()">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
// Función para abrir/cerrar modal
function toggleModal(open = true) {
    const modal = document.getElementById('crud-modal');
    if (open) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    } else {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
}

// Event listeners para los botones del modal
document.querySelectorAll('[data-modal-toggle="crud-modal"]').forEach(button => {
    button.addEventListener('click', () => toggleModal(true));
});

document.querySelectorAll('[data-modal-hide="crud-modal"]').forEach(button => {
    button.addEventListener('click', () => toggleModal(false));
});

// Cerrar modal al hacer clic fuera
document.getElementById('crud-modal').addEventListener('click', (e) => {
    if (e.target === e.currentTarget) {
        toggleModal(false);
    }
});

// Búsqueda en tiempo real
document.addEventListener('DOMContentLoaded', function() {
    const liveSearch = document.getElementById('live-search');
    const searchClear = document.getElementById('search-clear');
    const userRows = document.querySelectorAll('tbody tr');
    
    liveSearch.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        let hasMatches = false;
        
        userRows.forEach(row => {
            const name = row.querySelector('td:nth-child(1) .text-sm.font-medium').textContent.toLowerCase();
            const email = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            
            if (name.includes(term) || email.includes(term)) {
                row.classList.remove('hidden');
                hasMatches = true;
            } else {
                row.classList.add('hidden');
            }
        });
        
        searchClear.classList.toggle('hidden', term === '');
    });
    
    searchClear.addEventListener('click', function() {
        liveSearch.value = '';
        liveSearch.dispatchEvent(new Event('input'));
        liveSearch.focus();
    });
});
</script>

<!-- Estilos adicionales -->
<style>
.delete-form {
    display: inline-block;
}
</style>
</x-layouts.app>