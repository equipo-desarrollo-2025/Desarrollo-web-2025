<x-layouts.app>
    <style>
        [x-cloak] { display: none !important; }
        
        /* Estilos para modo oscuro */
        .dark .bg-white {
            background-color: #1f2937 !important; /* bg-gray-800 */
        }
        .dark .text-gray-900 {
            color: #f3f4f6 !important; /* text-gray-100 */
        }
        .dark .border-gray-100 {
            border-color: #374151 !important; /* border-gray-700 */
        }
        .dark .bg-gray-50 {
            background-color: #111827 !important; /* bg-gray-900 */
        }
        .dark .text-gray-500 {
            color: #9ca3af !important; /* text-gray-400 */
        }
        .dark .divide-gray-200 {
            border-color: #374151 !important; /* divide-gray-700 */
        }
        .dark .bg-blue-50 {
            background-color: #1e40af !important; /* bg-blue-900 */
        }
        .dark .from-blue-50 {
            --tw-gradient-from: #1e40af !important; /* from-blue-900 */
        }
        .dark .to-indigo-50 {
            --tw-gradient-to: #3730a3 !important; /* to-indigo-900 */
        }
    </style>

    <div class="px-2 relative" x-cloak x-data="{...}">
        <!-- Contenedor principal con altura fija -->
        <div class="container mx-auto h-[calc(100vh-150px)] flex flex-col">
            <!-- Card contenedora con flex-grow para ocupar espacio disponible -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden dark:bg-gray-800 dark:border-gray-700 flex flex-col flex-grow">
                <!-- Header con gradiente -->
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900 dark:to-indigo-900 dark:border-gray-700">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <!-- Título -->
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Gestión de Usuarios
                        </h2>

                        <!-- Buscador -->
                        <div class="relative w-full max-w-md mx-auto my-2 md:my-0">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fas fa-search text-gray-400 dark:text-gray-500"></i>
                            </div>
                            <input 
                                type="text" 
                                id="live-search" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" 
                                placeholder="Buscar usuarios por nombre o email..." 
                                autocomplete="off"
                            />
                            <div id="search-clear" class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer hidden">
                                <i class="fas fa-times text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"></i>
                            </div>
                        </div>

                        <!-- Botón Nuevo Usuario -->
                        <button data-modal-target="crud-modal" data-modal-toggle="crud-modal" 
                            class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" 
                            type="button">
                            <i class="fas fa-plus mr-2"></i> Nuevo Usuario
                        </button>
                    </div>
                </div>
               
                <!-- Contenedor de tabla con scroll vertical -->
             <div class="overflow-x-auto flex-grow w-full">
                <div class="h-[400px] overflow-y-200">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                       <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                        Nombre
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                        Email
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                        Dependencia
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                        Rol
                                    </th>
                                    <th scope="col" class="px-10 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                        Estado
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                                @foreach ($users as $user)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-500 text-white rounded-full flex items-center justify-center dark:bg-blue-600">
                                                {{ strtoupper(Str::substr($user->name, 0, 2) )}}
                                            </div>
                                            <div class="ml-2">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $user->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-1 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{$user->email}}
                                    </td>   
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($user->dependencies->isNotEmpty())
                                            <div class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                                @foreach($user->dependencies as $dependency)
                                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-1 mb-1 dark:bg-blue-900 dark:text-blue-200">
                                                        {{ $dependency->name }}
                                                        @if($dependency->pivot->es_actual)
                                                            <span class="ml-1 text-green-500">✓</span>
                                                        @endif
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-sm font-medium text-gray-600 dark:text-gray-400">Sin dependencias</div>
                                        @endif
                                    </td>
  
                                    <td class="px-1 py-4 whitespace-nowrap">
                                        @php
                                            $roleNames = [
                                                'servant' => 'Funcionario',                          
                                                'manager' => 'Administrador',
                                            ];
                                            
                                            $roleName = $user->roles->first()->name ?? 'user';
                                            $displayName = $roleNames[$roleName] ?? ucfirst($roleName);
                                            
                                            $roleColors = [
                                                'servant' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',                         
                                                'manager' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                            ];
                                            $colorClass = $roleColors[$roleName] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                        @endphp
                                        
                                        <span class="px-2 py-1 text-xs leading-5 font-semibold rounded-full {{ $colorClass }}">
                                            {{ $displayName }}
                                        </span>
                                    </td>

                                    <td class="px-10 py-4 whitespace-nowrap">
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
                                            
                                            <!-- Estado del WorkPlan -->
                                            <div class="w-10 py-10">
                                                @if($latestWorkplan)
                                                    <form method="POST" action="{{ route('admin.workplans.finish', $latestWorkplan) }}" x-ref="statusForm">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button 
                                                            type="button"
                                                            @click="isActive = !isActive; loading = true; $refs.statusForm.submit()"
                                                            :class="{
                                                                'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': isActive,
                                                                'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300': !isActive,
                                                                'opacity-50 cursor-not-allowed': loading
                                                            }"
                                                            class="px-3 py-1 text-xs leading-5 font-semibold rounded-full transition-colors duration-200 flex items-center"
                                                            :disabled="loading">
                                                            <span x-text="isActive ? 'Activo' : 'Inactivo'"></span>
                                                            <svg x-show="loading" class="animate-spin ml-1 h-3 w-3 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="px-2 py-1 text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                        Sin PT
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Botón para asignar nuevo WorkPlan -->
                                            <div class="px-6 ">
                                                <button x-show="!isActive"
                                                    @click="showAssignForm = true"
                                                    class="px-2 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors dark:bg-blue-600 dark:hover:bg-blue-700">
                                                    Asignar Plan de Trabajo
                                                </button>
                                            </div>

                                            <!-- Modal para asignar nuevo WorkPlan -->
                                            <div x-show="showAssignForm" 
                                                x-transition:enter="transition ease-out duration-300"
                                                x-transition:enter-start="opacity-0"
                                                x-transition:enter-end="opacity-100"
                                                x-transition:leave="transition ease-in duration-200"
                                                x-transition:leave-start="opacity-100"
                                                x-transition:leave-end="opacity-0"
                                                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" 
                                                style="display: none;">
                                                <div class="bg-white rounded-lg p-6 w-full max-w-md dark:bg-gray-800" @click.away="showAssignForm = false">
                                                    <h3 class="text-lg font-medium mb-4 dark:text-white">Asignar nuevo WorkPlan</h3>
                                                    
                                                    <form method="POST" action="{{ route('admin.workplans.store') }}" @submit.prevent="
                                                        loading = true;
                                                        fetch($el.action, {
                                                            method: 'POST',
                                                            body: new FormData($el),
                                                            headers: {
                                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                                'Accept': 'application/json'
                                                            }
                                                        })
                                                        .then(response => response.json())
                                                        .then(data => {
                                                            if(data.success) {
                                                                showAssignForm = false;
                                                                window.location.reload();
                                                            }
                                                        })
                                                        .catch(error => {
                                                            console.error('Error:', error);
                                                        })
                                                        .finally(() => loading = false);
                                                    ">
                                                        @csrf
                                                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                        <input type="hidden" name="status" value="process">
                                                        
                                                        <div class="mb-4">
                                                            <label for="dependency_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Dependencia</label>
                                                            <select id="dependency_id" name="dependency_id" required
                                                                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                                                <option value="">Seleccione una dependencia</option>
                                                                @foreach($dependencies as $dependency)
                                                                    <option value="{{ $dependency->id }}">{{ $dependency->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="grid grid-cols-2 gap-4 mb-4">
                                                            <div>
                                                                <label for="year" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Año</label>
                                                                <select id="year" name="year"
                                                                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                                                    @for($i = date('Y'); $i <= date('Y') + 2; $i++)
                                                                        <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                                                                    @endfor
                                                                </select>
                                                            </div>
                                                            
                                                            <div>
                                                                <label for="quarter" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Trimestre</label>
                                                                <select id="quarter" name="quarter" required
                                                                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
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
                                                        
                                                        <div class="flex justify-end space-x-3">
                                                            <button type="button" @click="showAssignForm = false"
                                                                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                                                Cancelar
                                                            </button>

                                                            <button type="submit"
                                                                    @click="if(!loading) { loading = true; $el.form.submit(); }"
                                                                    :disabled="loading"   
                                                                    class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
                                                                Crear y Asignar
                                                                <svg x-show="loading" class="animate-spin ml-1 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <!-- Botón Editar -->
                                        <a href="{{route('admin.users.edit', $user)}}" class="text-blue-600 hover:text-blue-900 mr-3 dark:text-blue-400 dark:hover:text-blue-300">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <!-- Botón Eliminar -->
                                        <form action="{{ route('admin.users.destroy', $user) }}" 
                                            method="POST"
                                            class="delete-form inline"
                                            onsubmit="return confirm('¿Estás seguro de eliminar este usuario? \nEsta acción no se puede deshacer.')">
                                            @csrf
                                            @method('DELETE')
                                            
                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800 transition dark:text-red-400 dark:hover:text-red-300"
                                                    @if($user->id === auth()->id()) disabled title="No puedes eliminarte a ti mismo" @endif>
                                                <i class="fas fa-trash-alt mr-1"></i> Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div id="modal-backdrop" class="hidden fixed inset-0 z-40 bg-black/30 backdrop-blur-sm transition-opacity dark:bg-black/50" aria-hidden="true"></div>

        <div id="crud-modal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto">
            <!-- Modal Container -->
            <div class="relative w-120 max-w-4x1">
                <!-- Modal Content -->
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-lg dark:border-gray-800 bg-gradient-to-r from-blue-400 to-blue-500 dark:from-blue-800 dark:to-blue-900">
                        <h3 class="text-lg font-semibold text-white">
                            Crear Nuevo Usuario
                        </h3>
                        <button type="button" class="text-white hover:bg-white/20 rounded-lg text-sm w-8 h-8 flex justify-center items-center transition-colors" data-modal-hide="crud-modal">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                            </svg>
                            <span class="sr-only">Cerrar modal</span>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <form class="p-4 md:p-5" action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        <div class="grid gap-4 mb-4 grid-cols-2">
                            <!-- Nombre -->
                            <div class="col-span-2">
                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nombre</label>
                                <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="Ej. Juan Pérez" required>
                            </div>
                            
                            <!-- Email -->
                            <div class="col-span-2">
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                                <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="ejemplo@dominio.com" required>
                            </div>
                            
                            <!-- Contraseña -->
                            <div class="col-span-2 sm:col-span-1">
                                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Contraseña</label>
                                <input type="password" name="password" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="••••••••" required>
                            </div>
                            
                            <!-- Rol -->
                            <div class="col-span-2 sm:col-span-1">
                                <label for="role" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Rol</label>
                                <select id="role" name="role" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required>
                                    <option value="" disabled selected>Seleccione un rol</option>
                                    @foreach($roles as $role)
                                        @unless($role->name == 'super-admin')
                                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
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
                                @error('role')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Dependencia (solo visible para ciertos roles) -->
                            <div class="col-span-2" id="workplan_fields">
                                <label for="dependency_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Dependencia</label>
                                <select name="dependency_id" id="dependency_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white">
                                    @foreach($dependencies as $dependency)
                                        <option value="{{ $dependency->id }}">{{ $dependency->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Creación de plan de trabajo -->
                            <div class="col-span-2">
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Crear plan de trabajo automático</label>
                                <div class="flex flex-wrap gap-4">
                                    <div class="flex items-center">
                                        <input id="create_workplan_true" name="create_workplan" type="radio" value="1" checked class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                        <label for="create_workplan_true" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Sí</label>
                                    </div>
                                    <div class="flex items-center">
                                        <input id="create_workplan_false" name="create_workplan" type="radio" value="0" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                        <label for="create_workplan_false" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Se creará automáticamente un plan de trabajo para el nuevo usuario</p>
                            </div>
                        </div>
                        
                        <!-- Botón de submit -->
                        <button type="submit" class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                            </svg>
                            Guardar Usuario
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('crud-modal');
        const modalBackdrop = document.getElementById('modal-backdrop');
        const modalToggle = document.querySelector('[data-modal-toggle="crud-modal"]');
        const modalClose = document.querySelector('[data-modal-hide="crud-modal"]');

        // Función para abrir modal
        function openModal() {
            modal.classList.remove('hidden');
            modalBackdrop.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Función para cerrar modal
        function closeModal() {
            modal.classList.add('hidden');
            modalBackdrop.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Abrir modal al hacer clic en el botón
        modalToggle.addEventListener('click', openModal);

        // Cerrar modal al hacer clic en el backdrop
        modalBackdrop.addEventListener('click', closeModal);

        // Cerrar modal al hacer clic en la X
        if (modalClose) {
            modalClose.addEventListener('click', function(e) {
                e.stopPropagation();
                closeModal();
            });
        }

        // Cerrar modal con tecla ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Buscador en tiempo real
        const liveSearch = document.getElementById('live-search');
        const searchClear = document.getElementById('search-clear');
        const userRows = document.querySelectorAll('tbody tr');
        
        function filterUsers(searchTerm) {
            const term = searchTerm.toLowerCase();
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
            
            // Mostrar u ocultar mensaje de no resultados
            const noResults = document.getElementById('no-results');
            if (noResults) {
                noResults.classList.toggle('hidden', hasMatches);
            }
        }
        
        // Evento de búsqueda en tiempo real
        liveSearch.addEventListener('input', function(e) {
            const searchTerm = e.target.value.trim();
            
            // Mostrar/ocultar botón de limpiar
            searchClear.classList.toggle('hidden', searchTerm === '');
            
            // Filtrar resultados
            filterUsers(searchTerm);
        });
        
        // Limpiar búsqueda
        searchClear.addEventListener('click', function() {
            liveSearch.value = '';
            liveSearch.focus();
            searchClear.classList.add('hidden');
            filterUsers('');
        });
        
        // Agregar mensaje cuando no hay resultados si no existe
        if (!document.getElementById('no-results')) {
            const tbody = document.querySelector('tbody');
            const noResultsRow = document.createElement('tr');
            noResultsRow.id = 'no-results';
            noResultsRow.classList.add('hidden');
            noResultsRow.innerHTML = `
                <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                    No se encontraron usuarios que coincidan con tu búsqueda
                </td>
            `;
            tbody.appendChild(noResultsRow);
        }
    });
    </script>

    <!-- Incluye Font Awesome para los iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</x-layouts.app>