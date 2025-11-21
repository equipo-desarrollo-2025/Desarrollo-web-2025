<?php 

    // Asegúrate de importar tu modelo Workplan al inicio del archivo
 use App\Models\WorkPlan;
use Illuminate\Support\Facades\Auth;

// Obtener el WorkPlan en proceso donde el created_by coincide con el usuario actual
$processWorkplan = WorkPlan::where('status', 'process')
                          ->where('created_by', Auth::id())
                          ->first();
  $groups =[
         'dashboard' => [
        [
            'name' => 'Inicio',
            'icon' => 'cube',
            'url' => route('dashboard'),
            'current'=> request()->routeIs('dashboard'),
        ],
         [
            'name' => 'Planes De Trabajo',
            'icon' => 'briefcase',
            'url' => route('admin.workplans.index'),
            'current'=> request()->routeIs('admin.workplans.index'),
        ],
        [
            'name' => 'Usuarios',
            'icon' => 'user-group',
            'url' => route('admin.users.index'),
            'current'=> request()->routeIs('admin.users.index'),
            'permission' => 'view users',
        ],
        [
            'name' => 'Cronograma',
            'icon' => 'calendar-days',
            'url' => route('admin.timeline.index'),
            'current'=> request()->routeIs('admin.timeline.index'),
            'permission' => 'view users',
        ],
       
        [
            'name' => 'Dependencias',
            'icon' => 'building-library',
            'url' => route('admin.dependencies.index'),
            'current'=> request()->routeIs('admin.dependencies.index'),
            'permission' => 'view users',
        ],
         [
                    'name' => 'Actividades',
                    'icon' => 'list-bullet',
                    'current' => request()->routeIs('admin.activities.*'),
                    'permission' => 'create activities',
                    'children' => [ // Sub-submenús
                    [
                        'name' => 'Completado',
                        'icon' => 'check-circle',
                        'url' => $processWorkplan 
                            ? route('admin.workplans.status', [
                                'workplan' => $processWorkplan->id,
                                'status' => 'FINISHED' // Usar minúsculas para consistencia
                            ])
                            : '#',
                        'disabled' => !$processWorkplan,
                        'current' => request()->routeIs('admin.workplans.status') && 
                                    strtolower(request()->status) === 'FINISHED'
                    ],
                    [
                        'name' => 'Borrador',
                        'icon' => 'pencil-square',
                        'url' => $processWorkplan 
                            ? route('admin.workplans.status', [
                                'workplan' => $processWorkplan->id,
                                'status' => 'DRAFT'
                            ])
                            : '#',
                        'disabled' => !$processWorkplan,
                        'current' => request()->routeIs('admin.workplans.status') && 
                                    strtolower(request()->status) === 'DRAFT'
                    ]
                    ],
                ],
       
       
        [
                'name' => 'Notificaciones',
                'icon' => 'bell',
                 'url' => route('admin.activities.notifications'),
                'current' => request()->routeIs('admin.activities.*'),
               
                
        ],
        [
            'name' => 'Estadisticas',
            'icon' => 'rectangle-group',
            'url' => route('admin.statistics.index'),
            'current'=> request()->routeIs('admin.statistics.index'),
            
           
         ],
           [
            'name' => 'Evidencias',
            'icon' => 'document-magnifying-glass',
            'url' => route('admin.activities.manage-evidences'),
            'current'=> request()->routeIs('admin.activities.manage-evidences'),
            'permission' => 'view users',
            
           
         ],

    
],
];
?>

@yield('content')

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
         @include('partials.head') 
      
    </head>
     <body class="min-h-screen  bg-zinc-50 bg-green-100 dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />
            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>   


    <flux:navlist variant="outline">
    @foreach ($groups as $group => $links)
        @php
            // Filtrar enlaces principales (1er nivel)
            $filteredLinks = array_filter($links, function($link) {
                return !isset($link['permission']) || auth()->user()->can($link['permission']);
            });
        @endphp
        
        @if(count($filteredLinks) > 0)
            <flux:navlist.group :heading="$group" class="grid">
                @foreach ($filteredLinks as $link)
                    @if(isset($link['children']))
                        <!-- Menú desplegable (2do nivel) -->
                        @php
                            // Filtrar hijos (2do nivel)
                            $filteredChildren = array_filter($link['children'], function($child) {
                                return !isset($child['permission']) || auth()->user()->can($child['permission']);
                            });
                        @endphp

                        @if(count($filteredChildren) > 0)
                            <div x-data="{ open: {{ $link['current'] ? 'true' : 'false' }} }">
                                <button 
                                    @click="open = !open"
                                    class="flex items-center justify-between w-full px-4 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-700"
                                    :class="{ 'bg-zinc-100 dark:bg-zinc-700': open || {{ $link['current'] ? 'true' : 'false' }} }"
                                >
                                    <div class="flex items-center space-x-2">
                                     <x-heroicon-o-chevron-down class="w-4 h-4" /> 
                                        <span>{{ $link['name'] }}</span>
                                    </div>
                                   <x-heroicon-o-chevron-down class="w-4 h-4 transition-transform" x-bind:class="{ 'rotate-180': open }" />  </button>
                                
                                <div x-show="open" class="pl-8">
                                    @foreach($filteredChildren as $child)
                                        @if(isset($child['children']))
                                            <!-- Sub-submenú (3er nivel) -->
                                            @php
                                                // Filtrar nietos (3er nivel)
                                                $filteredSubChildren = array_filter($child['children'], function($subChild) {
                                                    return !isset($subChild['permission']) || auth()->user()->can($subChild['permission']);
                                                });
                                            @endphp

                                            @if(count($filteredSubChildren) > 0)
                                                <div x-data="{ openChild: {{ $child['current'] ? 'true' : 'false' }} }">
                                                    <button 
                                                        @click="openChild = !openChild"
                                                        class="flex items-center justify-between w-full px-4 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-700"
                                                    >
                                                        <div class="flex items-center space-x-2">
                                                            <x-icon :name="$child['icon']" class="w-5 h-5" />
                                                            <span>{{ $child['name'] }}</span>
                                                        </div>
                                                        <x-icon name="chevron-down" class="w-4 h-4 transition-transform" x-bind:class="{ 'rotate-180': openChild }" />
                                                    </button>
                                                    
                                                    <div x-show="openChild" class="pl-8">
                                                        @foreach($filteredSubChildren as $subChild)
                                                            <flux:navlist.item 
                                                                :icon="$subChild['icon']" 
                                                                :href="$subChild['url']" 
                                                                :current="$subChild['current']" 
                                                                wire:navigate
                                                            >
                                                                {{ $subChild['name'] }}
                                                            </flux:navlist.item>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <!-- Submenú simple (2do nivel) -->
                                            <flux:navlist.item 
                                                :icon="$child['icon']" 
                                                :href="$child['url']" 
                                                :current="$child['current']" 
                                                wire:navigate
                                            >
                                                {{ $child['name'] }}
                                            </flux:navlist.item>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Item sin hijos (1er nivel) -->
                        <flux:navlist.item 
                            :icon="$link['icon']" 
                            :href="$link['url']" 
                            :current="$link['current']" 
                            wire:navigate
                        >
                            {{ $link['name'] }}
                        </flux:navlist.item>
                    @endif
                @endforeach
            </flux:navlist.group>
        @endif
    @endforeach
</flux:navlist>
      
            <flux:spacer />

            <!-- Desktop User Menu -->
            <flux:dropdown position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />



<div class="flex items-center gap-2 cursor-pointer" onclick="logout()">
   <x-heroicon-o-arrow-left-on-rectangle class="w-5 h-5" />  
   <span>Salir</span>
</div>

<script>
    function logout() {
        // Crear un formulario dinámico
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = "{{ route('logout') }}";
        
        // Agregar CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = "{{ csrf_token() }}";
        form.appendChild(csrfInput);
        
        // Agregar al cuerpo del documento y enviar
        document.body.appendChild(form);
        form.submit();
    }
</script>





                </flux:menu>
            </flux:dropdown>
    
        </flux:sidebar>


    </body>    
    </html>
    {{ $slot }}
   
        

   

   