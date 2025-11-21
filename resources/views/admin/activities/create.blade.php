
    <div > 
    <flux:breadcrumbs  class="mb-4">
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="Route('admin.activities.index')">
            Acttividades
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item >
            Nuevo
        </flux:breadcrumbs.item>
           </flux:breadcrumbs>

  <div class=" bg-white px-4 pg-6 shadow-lg rounded-lg">
  
    <form class="delete-form" action="{{route('admin.activities.store')}}" method="POST">
        
        @csrf 
     
            <flux:input label="Nombre" name="name" value="{{old('name')}}" placeholder="Escribe el nombre" />
       
            <div class="flex justify-end mt-4" >

            <flux:button variant="primary" type="submit"  >
          Enviar
         </flux:button>
  </div>
    </form>
</div>
