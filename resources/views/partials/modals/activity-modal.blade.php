
<!-- Modal -->
<div id="activityModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
  <!-- Fondo oscuro con efecto blur -->
  <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" aria-hidden="true"></div>
  
  <!-- Contenido del modal - Contenedor principal centrado -->
  <div class="fixed inset-0 flex items-center justify-center p-4">
    <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl overflow-hidden w-full max-w-4xl mx-auto border border-gray-200 dark:border-gray-700">
      <!-- Encabezado con degradado -->
      <div class="bg-gradient-to-r from-blue-400 to-blue-600 dark:from-blue-700 dark:to-blue-800 p-6">
        <h3 class="text-xl font-semibold text-white flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg>
          Nueva Actividad
        </h3>
      </div>

   <!-- Cuerpo del modal -->
      <div class="p-6">
          <form id="activityForm" action="{{ route('admin.activities.store') }}" method="POST">
              @csrf
              <input type="hidden" name="work_plan_id" value="{{ $workplan->id ?? '' }}">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
  <!-- Columna Izquierda -->
            <div class="space-y-4">
              <!-- Nombre de la Actividad -->
              <div>
                <label for="task" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Nombre de la actividad <span class="text-red-500">*</span>
                </label>
                <input type="text" id="task" name="task" required
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                       placeholder="Ingrese el nombre de la actividad">
              </div>
              
              <!-- Indicador -->
              <div>
                <label for="indicator" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Indicador</label>
                <input type="text" id="indicator" name="indicator"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                       placeholder="Indicador de cumplimiento">
              </div>
              
              <!-- Objetivo -->
              <div>
                <label for="goal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta</label>
                <textarea id="goal" name="goal" rows="3"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                          placeholder="Describa el objetivo de la actividad"></textarea>
              </div>
              
              <!-- Fechas -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Fecha de Prevista</label>
                  <input type="date" id="start_date" name="start_date"
                         class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200">
                </div>

                <div>
                  <label for="estimated_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Fecha estimada</label>
                  <input type="date" id="estimated_date" name="estimated_date"
                         class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200">
                </div>
              </div>
            </div>
            
            <!-- Columna Derecha -->
            <div class="space-y-4">
              <!-- Tipo de Articulación -->
              <fieldset class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                <legend class="px-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Tipo de Articulación <span class="text-red-500">*</span>
                </legend>
                <div class="mt-2 space-y-3">
                  <div class="flex items-center">
                    <input id="pa_articulation" name="articulation_type" type="radio" value="pa_articulation" 
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="pa_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">PA</label>
                  </div>
                  <div class="flex items-center">
                    <input id="pmpa_articulation" name="articulation_type" type="radio" value="pmpa_articulation"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="pmpa_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">PMPA</label>
                  </div>
                  <div class="flex items-center">
                    <input id="pma_articulation" name="articulation_type" type="radio" value="pma_articulation"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="pma_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">PMA</label>
                  </div>
                  <div class="flex items-center">
                    <input id="lc_articulation" name="articulation_type" type="radio" value="lc_articulation"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="lc_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">LC</label>
                  </div>
                  <div class="flex items-center">
                    <input id="other_articulation" name="articulation_type" type="radio" value="other_articulation"
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                    <label for="other_articulation" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">Otro</label>
                  </div>
                </div>
              </fieldset>
              
              <!-- Descripción de Articulación (condicional) -->
              <div id="articulationDescriptionContainer" class="hidden transition-all duration-300 ease-in-out">
                <label for="articulation_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Descripción de Articulación</label>
                <textarea id="articulation_description" name="articulation_description" rows="2"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                          placeholder="Especifique el tipo de articulación"></textarea>
              </div>
              
              <!-- Interesados -->
              <div>
                <label for="stakeholders" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Involucrados</label>
                <textarea id="stakeholders" name="stakeholders" rows="3"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200"
                          placeholder="Liste los interesados en esta actividad"></textarea>
              </div>
            </div></div>
               <!-- Botones -->
          <div class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
            <button type="button" onclick="closeModal()"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
              Cancelar
            </button>
            <button type="submit" name="draft" value="true"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-gray-500 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-200">
              Guardar borrador
            </button>
            <button type="submit" name="submit" value="true"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200 shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30">
              Enviar actividad
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
 </div>
</div>

  <!-- ... -->

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // Selecciona todos los radio buttons de tipo de articulación
    const articulationRadios = document.querySelectorAll('input[name="articulation_type"]');
    const descriptionContainer = document.getElementById('articulationDescriptionContainer');
    
    // Añade event listener a cada radio button
    articulationRadios.forEach(radio => {
      radio.addEventListener('change', function() {
        // Si se selecciona "Otro", muestra el textarea
        if (this.value === 'other_articulation') {
          descriptionContainer.classList.remove('hidden');
        } else {
          descriptionContainer.classList.add('hidden');
        }
      });
    });
    
    // Comprueba si "Otro" está seleccionado al cargar la página
    const otherRadio = document.querySelector('input[value="other_articulation"]');
    if (otherRadio && otherRadio.checked) {
      descriptionContainer.classList.remove('hidden');
    }
  });
</script>
</div>