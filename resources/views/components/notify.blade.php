<div class="isolated-notify-container">
    @php
        $notifications = session('notifications') ?? [];
        // Compatibilidad con mckenziearts/laravel-notify
        if(session('notify')) {
            $notifications[] = [
                'type' => session('notify.type', 'info'),
                'message' => session('notify.message')
            ];
        }
    @endphp

    @foreach ($notifications as $notification)
        <div class="notify-alert notify-{{ $notification['type'] }}">
            {{ $notification['message'] }}
        </div>
    @endforeach
</div>

<style>
    .isolated-notify-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .notify-alert {
        min-width: 300px;
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 8px;
        color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideIn 0.3s forwards;
        display: flex;
        align-items: center;
    }
    .notify-success { background: #4CAF50; }
    .notify-error { background: #F44336; }
    .notify-warning { background: #FF9800; }
    .notify-info { background: #2196F3; }
    
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.notify-alert');
        
        alerts.forEach((alert, index) => {
            // Mostrar notificación
            setTimeout(() => {
                alert.style.animation = 'slideIn 0.3s forwards';
            }, index * 100);
            
            // Ocultar después de 5 segundos
            setTimeout(() => {
                alert.style.animation = 'slideOut 0.3s forwards';
                setTimeout(() => alert.remove(), 300);
            }, 5000 + (index * 300));
        });
    });
</script>