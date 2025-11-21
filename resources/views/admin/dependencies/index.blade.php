<x-layouts.app>

<!DOCTYPE html>
<html lang="es" class="h-full bg-gray-50 dark:bg-gray-900">



        <!-- Main content -->
       <main class=" px-3 py-4 rounded-lg  border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
   
            <div class="mb-4 flex items-center justify-between gap-4 w-full">     
    <!-- Panel de búsqueda (izquierda) -->
    <div class="relative w-full max-w-md"> <!-- Limitamos el ancho del buscador -->
        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <i class="fas fa-search text-gray-400"></i>
        </div>
        <input 
            type="text" 
            id="live-search" 
            class="block w-full pl-10 pr-10 py-2.5 text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-blue-500 focus:border-blue-500" 
            placeholder="Buscar dependencias..." 
            autocomplete="off"
        />
        <div id="search-clear" class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer hidden">
            <i class="fas fa-times text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"></i>
        </div>
    </div>

    <!-- Botón "Crear Dependencias" (derecha) -->
    <div class="flex-shrink-0"> <!-- Evita que el botón se encoja -->
        <a 
            href="{{ route('admin.dependencies.create') }}" 
            class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-5 rounded-full transition-all duration-300 shadow-lg hover:shadow-blue-500/30"
        >
            <i class="fas fa-plus"></i> <!-- Icono opcional -->
            Crear Dependencias
        </a>
    </div>
</div>
      <div class="">
            <!-- Tabla de dependencias -->
            <div class=" bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700 transition-smooth">
                <div class="overflow-x-auto ">
                    <table class=" min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Funcionarios
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Dependencia
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Descripción
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($dependencies as $dependency)
                            <tr class="dependency-row clickable-row hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-smooth">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                        {{ $dependency->active_users_count ?? $dependency->users_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $dependency->name }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($dependency->description, 60) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-3">
                                        <a href="{{ route('admin.dependencies.edit', $dependency) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 transition-smooth">
                                            <i class="fas fa-edit mr-1"></i> Editar
                                        </a>
                                        <form action="{{ route('admin.dependencies.destroy', $dependency) }}" method="POST" class="delete-form inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-smooth">
                                                <i class="fas fa-trash mr-1"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                    No se encontraron dependencias
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Paginación -->
                     {{ $dependencie->links() }}
               
            </div>
        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Búsqueda en tiempo real
        const searchInput = document.getElementById('live-search');
        const searchClear = document.getElementById('search-clear');
        const rows = document.querySelectorAll('tbody tr.dependency-row');

        function filterRows(searchTerm) {
            let hasMatches = false;
            const term = searchTerm.toLowerCase();
            
            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const description = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                
                if (name.includes(term) || description.includes(term)) {
                    row.style.display = '';
                    hasMatches = true;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Mensaje "no resultados"
            const noResults = document.getElementById('no-results-message');
            if (!noResults && !hasMatches && rows.length > 0) {
                const tbody = document.querySelector('tbody');
                tbody.insertAdjacentHTML('beforeend', `
                    <tr id="no-results-message">
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            No se encontraron resultados para "${searchTerm}"
                        </td>
                    </tr>
                `);
            } else if (noResults) {
                noResults.style.display = hasMatches ? 'none' : '';
                noResults.querySelector('td').textContent = `No se encontraron resultados para "${searchTerm}"`;
            }
        }

        searchInput.addEventListener('input', (e) => {
            searchClear.classList.toggle('hidden', !e.target.value);
            filterRows(e.target.value);
        });

        searchClear.addEventListener('click', () => {
            searchInput.value = '';
            searchInput.focus();
            searchClear.classList.add('hidden');
            filterRows('');
        });

        // Confirmación de eliminación
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Esta acción no se puede deshacer. Se eliminarán todos los planes de trabajo asociados.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "Cancelar",
                    backdrop: 'rgba(0,0,0,0.7)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
    </script>
</body>
</html>














    <script>
        forms = document.querySelectorAll('.delete-form');

        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();

                Swal.fire({
                    title: "Estas seguro?",
                    text: "No podras revertir esto, se borraran todos los planes de trabajos asociados!",
                    icon: "Advertebcia",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "si, eliminar!",

                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

</x-layouts.app>