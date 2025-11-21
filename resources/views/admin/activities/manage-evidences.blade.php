<x-layouts.app>


    <div class="evidence-container light-mode">
        <div class="evidence-card">
            <div class="evidence-card-header">
                <h2 class="evidence-card-title">Gestión de Evidencias</h2>
                <a href="{{ route('admin.activities.index') }}" class="btn-action btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>
            <div class="evidence-card-body">
                <!-- Filtros -->
                <div class="row filter-row">
                    <div class="col-md-3 filter-group">
                        <label class="filter-label">Filtrar por Mes:</label>
                        <select id="monthFilter" class="filter-control">
                            <option value="">Todos los meses</option>
                           @php
    $meses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    ];
@endphp

@foreach($meses as $num => $nombre)
    <option value="{{ $num }}">{{ $nombre }}</option>
@endforeach
                        </select>
                    </div>
                   
                    <div class="col-md-3 filter-group">
                        <label class="filter-label">Buscar:</label>
                        <input type="text" id="searchInput" class="filter-control" placeholder="Buscar...">
                        
        <!-- Tabla de evidencias -->
<div class="table-responsive table-container">
    <table class="evidence-table compact-table" id="evidenceTable">
        <thead>
            <tr>
                <th class="col-file">Nombre del Archivo</th>
                <th class="col-type">Tipo</th>
                <th class="col-size">Tamaño</th>
                <th class="col-user">Usuario</th>
                <th class="col-date">Fecha Subida</th>
                <th class="col-activity">Actividad</th>
                <th class="col-workplan">Workplan</th>
                <th class="col-actions">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activities as $activity)
                @if(!empty($activity->evidences))
                    @foreach($activity->evidences as $index => $evidence)
                    <tr data-workplan-id="{{ $activity->workplan_id }}" data-upload-date="{{ \Carbon\Carbon::parse($evidence['uploaded_at'])->format('Y-m-d') }}">
                        <td class="col-file">
                            <div class="file-name-cell">
                                <i class="fas fa-file mr-1"></i>
                                <span class="file-name-text" title="{{ $evidence['original_name'] }}">
                                    {{ Str::limit($evidence['original_name'], 25) }}
                                </span>
                            </div>
                        </td>
                        <td class="col-type">
                            @php
                                $extension = strtolower(pathinfo($evidence['path'], PATHINFO_EXTENSION));
                                $fileType = match ($extension) {
                                    'jpg', 'jpeg', 'png', 'gif' => ['icon' => 'fa-image', 'color' => 'info', 'text' => 'Img'],
                                    'pdf' => ['icon' => 'fa-file-pdf', 'color' => 'danger', 'text' => 'PDF'],
                                    'doc', 'docx' => ['icon' => 'fa-file-word', 'color' => 'primary', 'text' => 'Word'],
                                    'xls', 'xlsx' => ['icon' => 'fa-file-excel', 'color' => 'success', 'text' => 'Excel'],
                                    default => ['icon' => 'fa-file', 'color' => 'secondary', 'text' => 'Archivo']
                                };
                            @endphp
                            <span class="evidence-badge badge-{{ $fileType['color'] }}" title="{{ $fileType['text'] }}">
                                <i class="fas {{ $fileType['icon'] }}"></i>
                            </span>
                        </td>
                        <td class="col-size">{{ round($evidence['size'] / 1024, 2) }} KB</td>
                        <td class="col-user">
                            <span title="{{ $activity->workplan->user?->name ?? 'N/A' }}">
                                {{ Str::limit($activity->workplan->user?->name ?? 'N/A', 15) }}
                            </span>
                        </td>
                        <td class="col-date">
                            <span title="{{ \Carbon\Carbon::parse($evidence['uploaded_at'])->format('d/m/Y H:i') }}">
                                {{ \Carbon\Carbon::parse($evidence['uploaded_at'])->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="col-activity">
                            <span title="{{ $activity->task }}">
                                {{ Str::limit($activity->task, 20) }}
                            </span>
                        </td>
                        <td class="col-workplan">{{ $activity->workplan->quarter ?? 'N/A' }}</td>
                        <td class="col-actions">
                            <div class="action-buttons">
                                <a href="{{ Storage::url($evidence['path']) }}" target="_blank" class="btn-action btn-primary" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ Storage::url($evidence['path']) }}" download="{{ $evidence['original_name'] }}" class="btn-action btn-success" title="Descargar">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @endif
            @endforeach
        </tbody>
    </table>
</div>

    <button class="theme-toggle" id="themeToggle">
        <i class="fas fa-moon"></i>
    </button>

    <script>
    // Tema oscuro/claro
    document.addEventListener('DOMContentLoaded', function() {
        const themeToggle = document.getElementById('themeToggle');
        const body = document.querySelector('.evidence-container');
        
        // Verificar preferencia del usuario
        const savedTheme = localStorage.getItem('theme') || 'light';
        body.classList.add(savedTheme + '-mode');
        updateThemeIcon(savedTheme);
        
        // Alternar tema
        themeToggle.addEventListener('click', function() {
            if (body.classList.contains('light-mode')) {
                body.classList.remove('light-mode');
                body.classList.add('dark-mode');
                localStorage.setItem('theme', 'dark');
                updateThemeIcon('dark');
            } else {
                body.classList.remove('dark-mode');
                body.classList.add('light-mode');
                localStorage.setItem('theme', 'light');
                updateThemeIcon('light');
            }
        });
        
        function updateThemeIcon(theme) {
            const icon = themeToggle.querySelector('i');
            icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
    });

    // Filtros (jQuery puede ser reemplazado por vanilla JS si prefieres)
    document.addEventListener('DOMContentLoaded', function() {
        // Filtro en tiempo real
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const rows = document.querySelectorAll('#evidenceTable tbody tr');
            
            rows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                row.style.display = rowText.includes(searchText) ? '' : 'none';
            });
        });

        // Filtro por mes
        document.getElementById('monthFilter').addEventListener('change', function() {
            const month = this.value;
            const rows = document.querySelectorAll('#evidenceTable tbody tr');
            
            rows.forEach(row => {
                if (!month) {
                    row.style.display = '';
                    return;
                }
                
                const dateText = row.cells[4].textContent;
                const dateParts = dateText.split('/');
                const rowMonth = dateParts[1];
                row.style.display = rowMonth === month.padStart(2, '0') ? '' : 'none';
            });
        });

      document.getElementById('quarterFilter').addEventListener('change', function() {
    const quarter = this.value;
    const rows = document.querySelectorAll('#evidenceTable tbody tr');
    
    rows.forEach(row => {
        if (!quarter) {
            row.style.display = '';
            return;
        }
        
        const rowQuarter = row.dataset.quarter; // Asegúrate de agregar data-quarter a cada fila
        row.style.display = rowQuarter === quarter ? '' : 'none';
    });
});

        // Eliminar evidencia
        document.querySelectorAll('.delete-evidence').forEach(btn => {
            btn.addEventListener('click', function() {
                const activityId = this.dataset.activityId;
                const fileName = this.dataset.fileName;
                const row = this.closest('tr');
                
                if (confirm(`¿Estás seguro de querer eliminar "${fileName}"?`)) {
                    fetch(`/admin/activities/${activityId}/delete-evidence`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            file_name: fileName
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            row.style.transition = 'opacity 400ms';
                            row.style.opacity = '0';
                            setTimeout(() => row.remove(), 400);
                            showToast('Evidencia eliminada correctamente', 'success');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Error al eliminar la evidencia', 'error');
                    });
                }
            });
        });

        function showToast(message, type) {
            // Implementación básica de toast (puedes mejorarla)
            const toast = document.createElement('div');
            toast.style.position = 'fixed';
            toast.style.bottom = '20px';
            toast.style.left = '50%';
            toast.style.transform = 'translateX(-50%)';
            toast.style.padding = '10px 20px';
            toast.style.borderRadius = '4px';
            toast.style.color = 'white';
            toast.style.zIndex = '1000';
            toast.style.transition = 'all 0.3s ease';
            
            if (type === 'success') {
                toast.style.backgroundColor = '#10b981';
            } else {
                toast.style.backgroundColor = '#ef4444';
            }
            
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    });
    </script>








    <style>
        /* Estilos base */
        .evidence-container {
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .evidence-card {
            background: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 2px 10px var(--shadow-color);
            margin-bottom: 20px;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
        }
        
        .evidence-card-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--header-bg);
            border-radius: 8px 8px 0 0;
        }
        
        .evidence-card-title {
            color: var(--text-primary);
            font-weight: 600;
            margin: 0;
        }
        
        .evidence-card-body {
            padding: 20px;
        }
        
        /* Filtros */
        .filter-row {
            margin-bottom: 20px;
        }
        
        .filter-group {
            margin-bottom: 15px;
        }
        
        .filter-label {
            display: block;
            margin-bottom: 5px;
            color: var(--text-secondary);
            font-weight: 500;
        }
        
        .filter-control {
            width: 100%;
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid var(--border-color);
            background: var(--input-bg);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }
        
        .filter-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px var(--primary-shadow);
            outline: none;
        }
        
        /* Tabla */
        .evidence-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .evidence-table th {
            background: var(--header-bg);
            color: var(--text-primary);
            padding: 12px 15px;
            text-align: left;
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
        }
        
        .evidence-table td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            vertical-align: middle;
        }
        
        .evidence-table tr:hover td {
            background: var(--row-hover);
        }
        
        /* Badges */
        .evidence-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .badge-info {
            background-color: rgba(58, 159, 255, 0.2);
            color: #3a9fff;
        }
        
        .badge-danger {
            background-color: rgba(255, 71, 87, 0.2);
            color: #ff4757;
        }
        
        .badge-primary {
            background-color: rgba(88, 101, 242, 0.2);
            color: #5865f2;
        }
        
        .badge-success {
            background-color: rgba(51, 217, 178, 0.2);
            color: #33d9b2;
        }
        
        .badge-secondary {
            background-color: rgba(149, 165, 166, 0.2);
            color: #95a5a6;
        }
        
        /* Botones */
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 4px;
            margin: 0 2px;
            transition: all 0.2s ease;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }
        
        .btn-success {
            background: var(--success-color);
            color: white;
            border: none;
        }
        
        .btn-success:hover {
            background: var(--success-hover);
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: var(--danger-color);
            color: white;
            border: none;
        }
        
        .btn-danger:hover {
            background: var(--danger-hover);
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background: var(--secondary-color);
            color: white;
            border: none;
        }
        
        .btn-secondary:hover {
            background: var(--secondary-hover);
            transform: translateY(-1px);
        }
        
        /* Modo oscuro */
        .dark-mode {
            --bg-color: #1a1a2e;
            --card-bg: #16213e;
            --header-bg: #0f3460;
            --text-primary: #e6e6e6;
            --text-secondary: #b8b8b8;
            --border-color: #2c3a58;
            --shadow-color: rgba(0, 0, 0, 0.3);
            --input-bg: #2c3a58;
            --row-hover: #2c3a58;
            --primary-color: #4a6bdf;
            --primary-hover: #3a56c7;
            --primary-shadow: rgba(74, 107, 223, 0.3);
            --success-color: #10b981;
            --success-hover: #0d9e6e;
            --danger-color: #ef4444;
            --danger-hover: #dc2626;
            --secondary-color: #6b7280;
            --secondary-hover: #4b5563;
        }
        
        /* Modo claro */
        .light-mode {
            --bg-color: #f8f9fa;
            --card-bg: #ffffff;
            --header-bg: #f1f3f5;
            --text-primary: #212529;
            --text-secondary: #495057;
            --border-color: #dee2e6;
            --shadow-color: rgba(0, 0, 0, 0.05);
            --input-bg: #ffffff;
            --row-hover: #f8f9fa;
            --primary-color: #4a6bdf;
            --primary-hover: #3a56c7;
            --primary-shadow: rgba(74, 107, 223, 0.3);
            --success-color: #10b981;
            --success-hover: #0d9e6e;
            --danger-color: #ef4444;
            --danger-hover: #dc2626;
            --secondary-color: #6b7280;
            --secondary-hover: #4b5563;
        }
        
        /* Toggle de modo oscuro */
        .theme-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            background: var(--primary-color);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px var(--shadow-color);
            transition: all 0.3s ease;
        }
        
        .theme-toggle:hover {
            transform: scale(1.1);
        }
    </style>

</x-layouts.app>