<div>
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Dependencias</h2>
    </div>

    <!-- 🔍 Buscador en tiempo real -->
    <div class="pb-4 bg-white dark:bg-gray-900 rounded-lg">
        <label for="table-search" class="sr-only">Search</label>
        <div class="relative mt-1">
            <input 
                wire:model.live="search" <!-- Conexión con Livewire -->
                type="text" 
                class="form-control" 
                placeholder="Buscar por nombre o descripción..."
            >
        </div>
    </div>

    <!-- 🏗️ Tabla de resultados -->
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Name</th>
                    <th scope="col" class="px-6 py-3">Descripción</th>
                    <th scope="col" class="px-6 py-3">N° Funcionarios</th>
                    <th scope="col" class="px-6 py-3" width="10px">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dependencies as $dependency)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <td class="px-6 py-4">{{ $dependency->id }}</td>
                    <td class="px-6 py-4">{{ $dependency->name }}</td>
                    <td class="px-6 py-4">{{ $dependency->description }}</td>
                    <td class="px-6 py-4">{{ $dependency->users_count }}</td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.dependencies.edit', $dependency) }}" class="text-blue-600 hover:underline">
                                Edit
                            </a>
                            <form action="{{ route('admin.dependencies.destroy', $dependency) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- 📌 Paginación -->
    {{ $dependencies->links() }}
</div>
