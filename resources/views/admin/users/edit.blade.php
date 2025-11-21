<x-layouts.app >

<div > 
    <flux:breadcrumbs  class="mb-4">
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.users.index')">
            Usuarios
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item >
            Nuevo usuario
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>
 </div>

 <div class="bg-white px-8 py-8 shadow-xl rounded-xl border border-gray-100">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Editar Usuario</h2>
    
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Campo Nombre -->
            <div class="col-span-1">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Ej: Juan Pérez"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        required
                    >
                </div>
            </div>
            
            <!-- Campo Email -->
            <div class="col-span-1">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Correo Electrónico</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Ej: usuario@dominio.com"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        required
                    >
                </div>
            </div>
            
            <!-- Campo Contraseña (Opcional para edición) -->
            <div class="col-span-1">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Nueva Contraseña</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Dejar en blanco para no cambiar"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    >
                    <p class="text-xs text-gray-500">Mínimo 8 caracteres</p>
                </div>
            </div>

               <!-- Dependencia (solo visible para ciertos roles) -->
                <div class="col-span-1">
                <div class="space-y-2">
                        <label for="dependency_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Dependencia</label>
                        <select name="dependency_id" id="dependency_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white">
                            @foreach($dependencies as $dependency)
                                 <option value="{{ $dependency->id }}" 
                {{ $user->dependencies->where('pivot.es_actual', true)->first()?->id == $dependency->id ? 'selected' : '' }}>
                {{ $dependency->name }}
            </option>  @endforeach
                        </select>
                    </div>
                </div>
            <!-- Campo Rol -->
            <div class="col-span-1">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Rol del Usuario</label>
                    <select
                        name="role"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        required
                    >
                        <option value="" disabled>Seleccione un rol</option>
                                    @foreach($roles as $role)
                        @unless($role->name == 'super-admin')
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                @php
                                    // Mapear nombres de roles a nombres más amigables
                                    $roleNames = [
                                        'manager' => 'Administrador',
                                        'servant' => 'Funcionario',
                                    ];
                                    echo $roleNames[$role->name] ?? ucfirst(str_replace('-', ' ', $role->name));
                                @endphp
                            </option>
                        @endunless
                    @endforeach
                    </select>
                </div>
            </div>



            
        </div>

        <!-- Botones de acción -->
        <div class="flex justify-end space-x-4 pt-6">
            <a 
                href="{{ route('admin.users.update', $user) }}" 
                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
            >
                Cancelar
            </a>
            <button 
                type="submit" 
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition"
            >
                <i class="fas fa-save mr-2"></i> Actualizar Usuario
            </button>
        </div>
    </form>
</div>


</x-layouts.app>