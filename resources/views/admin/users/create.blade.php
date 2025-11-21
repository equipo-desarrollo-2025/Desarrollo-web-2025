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


  <div class="bg-white px-6 py-6 shadow-lg rounded-lg">
    <form class="delete-form" action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Campo Nombre -->
            <div class="col-span-1"  >
                <flux:input 
                    label="Nombre Completo" 
                    name="name" 
                    value="{{ old('name') }}" 
                    placeholder="Ej: Juan Pérez"
                    required
                />
            </div>
            
            <!-- Campo Email -->
            <div class="col-span-1">
                <flux:input 
                    label="Correo Electrónico" 
                    type="email"
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="Ej: usuario@dominio.com"
                    required
                />
            </div>
            
            <!-- Campo Contraseña -->
            <div class="col-span-1">
                <flux:input 
                    label="Contraseña" 
                    type="password"
                    name="password" 
                    placeholder="Mínimo 8 caracteres"
                    required
                    minlength="8"
                />
            </div>
            
            <!-- Campo Rol -->
            <div class="col-span-1">
                <flux:select 
                    label="Rol del Usuario"
                    name="role_id" > 
                     @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}
                            {{ $role->name }}>
                        </option>
                    @endforeach
                    <option value="">Seleccione un rol</option>
                    
                </flux:select>
            </div>
        </div>

        <!-- Botón de envío -->
        <div class="flex justify-end mt-6">
            <flux:button type="submit" class="bg-blue-600 hover:bg-blue-700">
                <i class="fas fa-save mr-2"></i> Guardar Usuario
            </flux:button>
        </div>
    </form>
</div>

  
</x-layouts.app>