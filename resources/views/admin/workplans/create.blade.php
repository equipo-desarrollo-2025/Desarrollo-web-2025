<x-layouts.app>

 <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Crear Nuevo Plan de Trabajo</h1>
            
            <form action="{{ route('admin.workplans.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Año -->
                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700">Año</label>
                        <select id="year" name="year" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @for($i = date('Y'); $i <= date('Y')+1; $i++)
                                <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <!-- Trimestre -->
                    <div>
                        <label for="quarter" class="block text-sm font-medium text-gray-700">Trimestre</label>
                        <select id="quarter" name="quarter" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="I">I Trimestre</option>
                            <option value="II">II Trimestre</option>
                            <option value="III">III Trimestre</option>
                        </select>
                    </div>
                    
                    <!-- Dependencia -->
                    <div class="md:col-span-2">
                        <label for="dependency_id" class="block text-sm font-medium text-gray-700">Dependencia</label>
                        <select id="dependency_id" name="dependency_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach($dependencies as $dependency)
                                <option value="{{ $dependency->id }}">{{ $dependency->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Estado (oculto, valor por defecto) -->
                    <input type="hidden" name="status" value="process">
                    <input type="hidden" name="is_finished" value="0">
                </div>
                
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('admin.workplans.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Guardar Plan
                    </button>
                </div>
            </form>
        </div>
    </div>


</x-layouts.app>
