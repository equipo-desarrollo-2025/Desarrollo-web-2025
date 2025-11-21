<x-layouts.app>


<div class="container mx-auto px-4 ">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gray-100 px-6 py-4 border-b border-gray-200">
            <h1 class="text-2xl font-semibold text-gray-800"></h1>
            <p class="text-gray-600">{{ $notifications->total() }}</p>
        </div>

        <!-- Notifications List -->
        <div class="divide-y divide-gray-200">
            @forelse($notifications as $notification)
            <div class="hover:bg-gray-50 transition duration-150 ease-in-out flex items-start">
                <!-- Notification content -->
                @if($notification->activity)
    <!-- Mostrar enlace normal -->
                <a href="{{ route('admin.activities.show', $notification->activity->id ?? '#') }}" class="flex-1">
                 @else
    <!-- Mostrar mensaje alternativo -->
    <span class="text-xs text-zinc-400">(Actividad no disponible)</span>
@endif
                    <div class="px-6 py-4 flex items-start">

                         <div class="flex items-center">
                <div  class="flex-shrink-0 h-10 w-10 bg-blue-500 text-white rounded-full flex items-center justify-center">
                  {{ strtoupper(Str::substr( $notification->user->name ?? 'NA', 0, 2)) }}

                </div>
              
            </div>
                        <!-- Icon -->
                      
<div class="flex-shrink-0 pt-1">
                        @if($notification->type === 'activity_approved')
                            <x-heroicon-o-check-circle class="h-6 w-6 text-green-500" />
                        @elseif($notification->type === 'activity_finished')
                            <x-heroicon-o-flag class="h-6 w-6 text-blue-500" />
                        @else
                            <x-heroicon-o-bell class="h-6 w-6 text-yellow-500" />
                        @endif
                       </div>

                        <!-- Content -->
                        <div class="ml-4 flex-1">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-medium text-gray-900">
                                    {{ $notification->message }}
                                </h3>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-500">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                   <!-- Delete button for individual notification -->                         
                                        <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}"
                                        x-data="{}" @submit.prevent="if(confirm('¿Estás seguro de eliminar esta notificación?')) $el.submit()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-gray-400 hover:text-red-500 transition"
                                                @click.stop>
                                            <x-heroicon-o-trash class="h-4 w-4" /> eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            @if($notification->activity)
                            <p class="mt-1 text-sm text-gray-500">
                                Actividad: {{ $notification->activity->task }}
                            </p>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            @empty
           <div class="px-6 py-8 text-center">
                <x-heroicon-o-inbox class="mx-auto h-12 w-12 text-gray-400" />
                <h3 class="mt-2 text-lg font-medium text-gray-900">No hay notificaciones</h3>
                <p class="mt-1 text-gray-500">No has recibido ninguna notificación todavía.</p>
            </div>
            @endforelse
        </div>

        @foreach(auth()->user()->unreadNotifications as $notification)
    @if($notification->type === 'date_change_request')
    <div class="alert alert-warning alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <h5><i class="fas fa-calendar-exclamation"></i> Solicitud de Cambio</h5>
        <p>{{ $notification->message }}</p>
        <div class="mt-2">
            <a href="{{ route('activities.show', $notification->activity_id) }}" 
               class="btn btn-sm btn-primary">
               <i class="fas fa-eye"></i> Ver Actividad
            </a>
            <button class="btn btn-sm btn-success" 
                    onclick="markAsRead('{{ $notification->id }}')">
                <i class="fas fa-check"></i> Marcar como leído
            </button>
        </div>
    </div>
    @endif
@endforeach

<script>
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/mark-as-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>


        <!-- Pagination -->
        @if($notifications->hasPages())
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>

</x-layouts.app>