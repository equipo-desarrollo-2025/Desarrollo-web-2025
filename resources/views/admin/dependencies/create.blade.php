<x-layouts.app >

    <div > 
    <flux:breadcrumbs  class="mb-4">
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.dependencies.index')">
            Dependencias
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item >
            nuevo
        </flux:breadcrumbs.item>
           </flux:breadcrumbs>

  <div class=" bg-white px-4 pg-6 shadow-lg rounded-lg mb-4">
  
    <form class="delete-form" action="{{route('admin.dependencies.store')}}" method="POST">
        
        @csrf 
            <dt class="mb-4">
            <flux:input label="Dependencia" name="name" value="{{old('name')}}" placeholder="Escribe el nombre" />
            </dt> 
            <dt>
            <flux:input label="Descripcion" name="description" value="{{old('description')}}" placeholder="Escribe la descricion" />
             </dt>

            <div class="flex justify-end mt-4" >

            <flux:button variant="primary" type="submit"  >
          Enviar
         </flux:button>
         
             </div>
    </form>
</div>

</x-layouts.app>