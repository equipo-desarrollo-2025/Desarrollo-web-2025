<x-layouts.app :title="__('Dashboard')">





<main class="px-2 py-2 rounded-lg border border-gray-100 dark:border-gray-700 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900">
<div class="">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 px-4">
        <div class="w-full md:w-1/2">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input 
                    type="text" 
                    id="searchInput"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5" 
                    placeholder="Buscar actividades..."
                    autocomplete="off"
                >
            </div>
        </div>
    </div>

    <!-- Tarjetas de Actividades -->
    <div id="activitiesContainer">
        @include('partials.activities_list', ['activities' => $activities])
    </div>

    <!-- Paginación -->
    @if($activities->hasPages())
        <div class=" pagination-container">
            {{ $activities->links('pagination::bootstrap-4') }}
</div>
    @endif
</div>
   </div>
     </main>

 
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.trim();
        
        fetch(`?search=${encodeURIComponent(searchTerm)}&ajax=1`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('activitiesContainer').innerHTML = data.html;
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>

</x-layouts.app>
