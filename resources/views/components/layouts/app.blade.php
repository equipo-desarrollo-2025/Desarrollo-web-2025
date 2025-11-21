

<x-layouts.app.sidebar :title="$title ?? null">

               <!-- Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Animate.css (opcional para animaciones) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<flux:main class="!px-0 !mx-0 " x-data x-init="$el.style.marginTop = '0'; $el.style.paddingTop = '0'">
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <div class="relative" x-cloak x-data="{...}">
      


   <div class="-mt-[var(--flux-main-margin)]">
     <!-- Layout principal con header fijo -->
<header x-data="{ scrolled: false }" 
        @scroll.window="scrolled = window.scrollY > 10"
        :class="scrolled ? ' bg-zinc-50 bg-green-100 dark:bg-zinc-800 ' : 'border-zinc-200 dark:border-zinc-700 dark:bg-zinc-900'"
        class="sticky top-0 z-50 transition-colors duration-300 border-zinc-200 dark:border-zinc-700">

        <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
        <!-- Lado izquierdo: Nombre de la ruta/vista y toggle del sidebar -->
        <div class="flex items-center gap-4">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            
            <!-- Nombre de la vista actual -->
            <h1 class="hidden md:block text-lg font-semibold text-gray-500 dark:text-white">
              
@props(['title' => null])

@php
    if (empty($title)) {
        $routeName = Route::currentRouteName();
        
        // Mapeo completo de rutas a nombres personalizados
        $routeTitles = [
            'dashboard' => 'Inicio',
            'admin.dependencies.index' => 'Lista de Dependencias',
            'admin.dependencies.create' => 'Crear Dependencia',
            'admin.dependencies.edit' => 'Editar Dependencia',
            'admin.users.index' => 'Gestión de Usuarios',
            'admin.activities.show' => 'Actividad',
            'admin.users.edit' => 'Editar Usuario',
            'admin.workplans.index' => 'Planes de Trabajo',
             'admin.workplans.status' => '',
             'admin.activities.manage-evidences'=> '',
              'admin.workplans.edit' => 'Plan de Trabajo',
            'admin.activities.index' => 'Actividades',
             'admin.activities.notifications' => 'Notificaciones',
            'admin.activities.create' => 'Nueva Actividad',
            'admin.activities.edit' => 'Editar Actividad',
            'admin.timeline.index' => 'Cronograma',
            'admin.statistics.index' => 'Estadísticas',
            'settings.profile' => 'Mi Perfil',
            // Agrega más rutas según necesites
        ];
        
        // Si la ruta no está en el mapeo, mostrar un nombre generado más presentable
        $title = $routeTitles[$routeName] ?? ucwords(str_replace(['.', '-', '_'], ' ', $routeName));
    }
@endphp

<h1 {{ $attributes->merge(['class' => 'text-lg font-semibold text-gray-500 dark:text-white']) }}>
    {{ $title }}
</h1>
        
        </div>

                           <!-- Spacer -->
                           <div class="flex-1"></div>
                        
                           
                           <!-- Notification and user menu -->
                               @php
                             $unreadCount = auth()->user()->unreadNotifications()->count();
                            @endphp
                                  
                            <div class="flex items-center gap-4">
       
        @php
    $workplansInProcess = auth()->user()->workplans()->where('status', 'process')->count();
@endphp

@if($workplansInProcess > 0)

                           <!-- boton  -->
                              @can('create activities')
                            <button 
                                    onclick="openActivityModal()"
                                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-5 rounded-full transition-all duration-300 shadow-lg hover:shadow-blue-500/30"
                                    >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Crear
                                    </button>
                             @endcan           
@endif
                       @push('modals')
                           @include('partials.modals.activity-modal', ['workplan' => $workplan ?? null])
                  @endpush


<style>
    [x-cloak] { display: none !important; }
</style>
<div class="relative" x-cloak x-data="{...}">
    <!-- ... resto del código ... -->



<div class="relative" x-data="{
    open: false,
    unreadCount: {{ auth()->user()->notifications()->where('read', false)->count() }},
    markAllAsRead() {
        if (this.unreadCount > 0) {
            fetch('{{ route('notifications.mark-all-read') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.unreadCount = 0;
                    // Actualizar visualmente las notificaciones a leídas
                    document.querySelectorAll('.notification-item').forEach(item => {
                        item.classList.remove('font-bold');
                        const icon = item.querySelector('x-icon');
                        if (icon) {
                            icon.classList.add('text-zinc-400', 'dark:text-zinc-400');
                            icon.classList.remove('text-red-500', 'text-yellow-500', 'dark:text-red-400', 'dark:text-yellow-400');
                        }
                    });
                }
            });
        }
    }
}">

 <button @click="
        open = !open;
        if(open) {
            markAllAsRead();
        }
    " class="flex items-center justify-center rounded-full p-2 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-zinc-200">
        <x-heroicon-o-bell class="h-5 w-5" />
        <template x-if="unreadCount > 0">
            <span class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs font-medium text-white notification-badge"
                x-text="unreadCount">
            </span>
        </template>
    </button>


<div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-100 rounded-md shadow-lg bg-white dark:bg-zinc-600 ring-1 ring-gray-300 dark:ring-gray-500 z-50">
       <div class="p-4 border-b border-gray-200 dark:border-gray-500">
        <h3 class="text-sm font-medium text-zinc-900 dark:text-white">Notificaciones</h3>
    </div>
    
    <div class="max-h-60 overflow-y-auto ">
        @forelse(auth()->user()->notifications()->with('activity')->latest()->take(5)->get() as $notification)
           @if($notification->activity)
    <!-- Mostrar enlace normal -->
        <a href="{{ route('admin.activities.show', $notification->activity->id) }}" 
               class="block px-4 py-3 hover:bg-zinc-100 dark:hover:bg-zinc-700 transition-colors duration-150 border-b border-zinc-200 dark:border-zinc-600">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                  @if($notification->type === 'overdue')
    <x-heroicon-s-exclamation-triangle 
        class="h-5 w-5 {{ $notification->read ? 'text-zinc-400' : 'text-red-500' }}" />
@elseif($notification->type === 'due_today')
    <x-heroicon-o-clock 
        class="h-5 w-5 {{ $notification->read ? 'text-zinc-400' : 'text-yellow-500' }}" />
@elseif($notification->type === 'due_soon')
    <x-heroicon-o-calendar 
        class="h-5 w-5 {{ $notification->read ? 'text-zinc-400' : 'text-blue-500' }}" />
@endif    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-zinc-900 dark:text-white {{ $notification->read ? '' : 'font-semibold' }}">
                            {{ $notification->message }}
                        </p>
                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </div>
                    @if(!$notification->read)
                        <span class="flex-shrink-0 ml-2 inline-block h-2 w-2 rounded-full bg-blue-500"></span>
                    @endif
                </div>
            </a>
@endif
        @empty
            <div class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">
                No hay notificaciones nuevas
            </div>
        @endforelse
    </div>
    
     <div class="p-2 border-t border-gray-200 dark:border-gray-500 text-center">
        <a href="{{ route('admin.activities.notifications') }}" 
           class="block text-xs font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400 dark:hover:text-primary-300 py-1">
            Ver todas las notificaciones
        </a>
    </div>
</div>
</div>
<script>
markAllAsRead() {
    if (this.unreadCount > 0) {
        fetch('{{ route('notifications.mark-all-read') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.unreadCount = 0; // Esto debería ocultar el badge por el x-if
                
                // Forzar actualización del DOM
                this.$nextTick(() => {
                    const badge = document.querySelector('.notification-badge');
                    if (badge) badge.style.display = 'none';
                });
                
                // Actualizar estilos visuales
                document.querySelectorAll('.notification-item').forEach(item => {
                    item.classList.remove('font-bold');
                    const icon = item.querySelector('x-icon');
                    if (icon) {
                        icon.classList.add('text-zinc-400', 'dark:text-zinc-400');
                        icon.classList.remove('text-red-500', 'text-yellow-500', 'dark:text-red-400', 'dark:text-yellow-400');
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar errores en las llamadas fetch
    const handleFetchError = (error) => {
        console.error('Error:', error);
        // Puedes mostrar una notificación al usuario si lo deseas
    };

    // Opcional: Actualizar el contador en tiempo real
    window.Echo && window.Echo.private(`notifications.${{{ auth()->id() }}}`)
        .listen('.NotificationRead', (data) => {
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                badge.textContent = data.unreadCount;
                if (data.unreadCount <= 0) {
                    badge.style.display = 'none';
                }
            }
        });
});
</script>
</div>
           
                           </div>
                           @fluxScripts
                       </div> 
                 </header> 
                 @include('components.notify')
       {{ $slot }}


   </div>
</div>

</flux:main>

  @stack('js')
      @if (session('swal'))
            <script>
                Swal.fire(@json(session('swal')));
            </script>   
        @endif

<script> 


// Abrir modal (acepta workplanId como parámetro opcional)
function openActivityModal(workplanId = null) {
    const modal = document.getElementById('activityModal');
    if (workplanId) {
        modal.querySelector('input[name="work_plan_id"]').value = workplanId;
    }
    modal.classList.remove('hidden');
}

// Cerrar modal
function closeModal() {
    document.getElementById('activityModal').classList.add('hidden');
}

// Cerrar al hacer clic fuera del contenido
document.getElementById('activityModal')?.addEventListener('click', (e) => {
    if (e.target === e.currentTarget) closeModal();
});

</script>
<body>
  
    @stack('modals') <!-- Aquí se inyectarán los modales -->
    @stack('scripts') <!-- Si necesitas JS específico -->
@include('components.notify')
 
   
</body>

    

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">





</x-layouts.app.sidebar>
