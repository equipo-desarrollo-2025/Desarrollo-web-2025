<x-layouts.app>

   <div  class=" mb-4 flex justify-between items-center "> 
    <flux:breadcrumbs >
        <flux:breadcrumbs.item :href="Route('dashboard')">
            Dashboard
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item >
            Notificaciones
        </flux:breadcrumbs.item>
         </flux:breadcrumbs>
  </div>
 
<div class="container">
    <h1>Mis Notificaciones</h1>

   
    <div class="notification-list">
      @foreach($notifications as $notification)
    <div class="notification-item">
        @if($notification->type === 'App\Notifications\ActivityFinishedNotification')
    <i class="fas fa-check-circle text-green-500"></i>
     <div class="notification-content">

        <p>
            -
            <strong>
                @if(is_array($notification->data['completed_by']))
                {{ $notification->data['completed_by']['name'] ?? 'Usuario desconocido' }}
                @isset($notification->data['completed_by']['funcionario'])
                ({{ ucfirst($notification->data['completed_by']['role']) }})
                @endisset
                @endif
            </strong>
        </p>

        <small>{{ $notification->created_at->diffForHumans() }}</small>
    </div>
      @elseif($notification->type === 'App\Notifications\OverdueActivityNotification')
      
   @if($notification->activity)
      <a href="{{ route('admin.activities.show', $notification->data['activity_id']) }}" class="notification-link">
            <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                <div class="notification-content">
                     <p>
                    <strong>Actividad vencida:</strong> 
                      {{ $notification->data['activity_name'] ?? 'Actividad sin nombre' }}                        
                        <strong>Fecha límite:</strong> 
                      {{ \Carbon\Carbon::parse($notification->data['estimated_date'])->format('d/m/Y') }}
                  </p>
                    <small>{{ $notification->created_at->diffForHumans() }}</small>
                </div>
      </a>


@elseif($notification->type === 'App\Notifications\ActivityApprovedNotification')
            <i class="fas fa-thumbs-up text-blue-500"></i>
              <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                <div class="notification-content">
                     <p>
                    <strong>Actividad vencida:</strong> 
                      {{ $notification->data['activity_name'] ?? 'Actividad sin nombre' }}                        
                        <strong>Fecha límite:</strong> 
                      {{ \Carbon\Carbon::parse($notification->data['estimated_date'])->format('d/m/Y') }}
                  </p>
                    <small>{{ $notification->created_at->diffForHumans() }}</small>
                </div>
      </a>
      <?
             notify()->success('La actividad se ha enviado correctamente!');
?>
        @endif
        
        <div class="notification-content">
            {{ $notification->data['message'] }}
            <small>{{ $notification->created_at->diffForHumans() }}</small>
        </div>
    </div>
@endforeach
    </div>
    
    {{ $notifications->links() }}
</div>


<style>
    .notification-list {
        border: 1px solid #eee;
        border-radius: 5px;
    }
    .notification-item {
        padding: 15px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
    }
    .notification-item.unread {
        background-color: #f8f9fa;
        font-weight: 500;
    }
    .notification-icon {
        margin-right: 15px;
        font-size: 1.5rem;
    }
    .notification-content {
        flex-grow: 1;
    }
    .mark-as-read {
        background: none;
        border: none;
        cursor: pointer;
    }
</style>


<script>
    document.querySelectorAll('.mark-as-read').forEach(button => {
        button.addEventListener('click', function() {
            fetch(`/notifications/${this.dataset.id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(() => {
                this.closest('.notification-item').classList.remove('unread');
                this.remove();
            });
        });
    });
    
    document.querySelectorAll('.notification-item').forEach(item => {
        item.addEventListener('click', function() {
            window.location.href = this.dataset.url;
        });
    });
</script>


</x-layouts.app>