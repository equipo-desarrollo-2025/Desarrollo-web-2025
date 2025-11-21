<x-layouts.app>
  
  <div  class=" mb-4 flex justify-between items-center "> 
    <flux:breadcrumbs >
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.workplans.index')">
            Planes De Trabajo
        </flux:breadcrumbs.item>
         <flux:breadcrumbs.item :href="Route('admin.workplans.edit', $activity->work_plan_id)">
            actividades
        </flux:breadcrumbs.item>
         <flux:breadcrumbs.item :href="Route('admin.activities.show', $activity)">
            actividad
        </flux:breadcrumbs.item>
          <flux:breadcrumbs.item >
            Editar
        </flux:breadcrumbs.item>
         </flux:breadcrumbs>
  </div>


<div class="container mx-auto px-4 py-6">
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Editar Actividad</h1>
    </div>
 <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            @csrf
            @method('PUT')

            <!-- Nombre de la Actividad -->
            <div class="mb-6">
                <label for="task" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Nombre de la actividad *
                </label>
                <input type="text" id="task" name="task" value="{{ old('task', $activity->task) }}" required
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
            </div>

            <!-- Grid de 2 columnas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Columna Izquierda -->
                <div class="space-y-6">
                    <!-- Indicador -->
                    <div>
                        <label for="indicator" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Indicador
                        </label>
                        <textarea id="indicator" name="indicator" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('indicator', $activity->indicator) }}</textarea>
                    </div>

                    <!-- Objetivo -->
                    <div>
                        <label for="goal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Meta
                        </label>
                        <textarea id="goal" name="goal" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('goal', $activity->goal) }}</textarea>
                    </div>

                    <!-- Fechas -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Fechas no puede ser editada -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                 <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Fecha de prevista
                                 </label>
                                            {{ $activity->start_date ? $activity->start_date->format('d/m/Y') : '-' }}
                                     </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            <label for="estimated_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                Fecha estimada
                                            </label>
                                            {{ $activity->estimated_date ? $activity->estimated_date->format('d/m/Y') : '-' }}
                                        </div>
    
                                    </td>                                                                           
                                </div>
                            </div>

                <!-- Columna Derecha -->
                <div class="space-y-6">



                    <!-- Tipo de Articulación -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tipo de Articulación
                        </label>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input type="radio" id="pa_articulation" name="articulation_type" value="pa_articulation"
                                    {{ old('articulation_type', $activity->pa_articulation ? 'pa_articulation' : '') == 'pa_articulation' ? 'checked' : '' }}
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded">
                                <label for="pa_articulation" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">PA</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" id="pmpa_articulation" name="articulation_type" value="pmpa_articulation"
                                    {{ old('articulation_type', $activity->pmpa_articulation ? 'pmpa_articulation' : '') == 'pmpa_articulation' ? 'checked' : '' }}
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded">
                                <label for="pmpa_articulation" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">PMPA</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" id="pma_articulation" name="articulation_type" value="pma_articulation"
                                    {{ old('articulation_type', $activity->pma_articulation ? 'pma_articulation' : '') == 'pma_articulation' ? 'checked' : '' }}
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded">
                                <label for="pma_articulation" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">PMA</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" id="lc_articulation" name="articulation_type" value="lc_articulation"
                                    {{ old('articulation_type', $activity->lc_articulation ? 'lc_articulation' : '') == 'lc_articulation' ? 'checked' : '' }}
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded">
                                <label for="lc_articulation" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">LC</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" id="other_articulation" name="articulation_type" value="other_articulation"
                                    {{ old('articulation_type', $activity->other_articulation ? 'other_articulation' : '') == 'other_articulation' ? 'checked' : '' }}
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded">
                                <label for="other_articulation" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">Otro</label>
                            </div>
                        </div>
                    </div>

                    <!-- Descripción de Articulación -->
                    <div>
                        <label for="articulation_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Descripción de Articulación
                        </label>
                        <textarea id="articulation_description" name="articulation_description" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('articulation_description', $activity->articulation_description) }}</textarea>
                    </div>

                    <!-- Interesados -->
                    <div>
                        <label for="stakeholders" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Involucrados
                        </label>
                        <textarea id="stakeholders" name="stakeholders" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ old('stakeholders', $activity->stakeholders) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.activities.show', $activity) }}" 
                   class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

</x-layouts.app>