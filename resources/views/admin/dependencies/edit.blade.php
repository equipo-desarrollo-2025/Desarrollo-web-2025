
<x-layouts.app>

<div > 
    <flux:breadcrumbs  class="mb-4">
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.dependencies.index')">
            Dependencias
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item >
            Editar
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>
</div>

  <div class=" bg-white px-4 pg-6 shadow-lg rounded-lg"> 
    <form action="{{route('admin.dependencies.update', $dependency)}}" method="POST">
        
        @csrf 
            @method('PUT')
                <dt class="mb-4">
            <flux:input label="Dependencia" name="name" value="{{old('name', $dependency->name)}}" placeholder="Escribe el nombre" />
                 <dt>
                <dt>
            <flux:input label="Descripcion" name="description" value="{{old('description', $dependency->description)}}" placeholder="Escribe la descricion" />
                </dt>


            <div class="flex justify-end mt-4" >
                <flux:button primary variant="primary" type="submit"  >
                    Enviar
                </flux:button>
           </div>
    </form>
</div>

</x-layouts.app>