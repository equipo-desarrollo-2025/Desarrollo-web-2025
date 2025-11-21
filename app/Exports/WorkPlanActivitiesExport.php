<?php

namespace App\Exports;

use App\Models\WorkPlan;
use App\Models\WorkPlanActivity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WorkPlanActivitiesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $workplanId;
    protected $workplan;
    protected $dependencyName;
    protected $userName;

    public function __construct($workplanId)
    {
        $this->workplanId = $workplanId;

        $this->workplan = WorkPlan::with(['dependency', 'user'])
            ->findOrFail($workplanId);

        $this->dependencyName = $this->workplan->dependency->name ?? 'N/A';
        $this->userName = $this->workplan->user->name ?? 'N/A';
    }


    public function collection()
    {
        // Cargar el workplan con sus actividades y dependencia
        $workplan = WorkPlan::with(['activities', 'dependency', 'user'])
            ->findOrFail($this->workplanId);

        // Para cada actividad, agregar manualmente la dependencia
        return $workplan->activities->map(function ($activity) use ($workplan) {
            $activity->dependency_name = $workplan->dependency->name ?? 'N/A';
            $activity->user_name = $activity->workPlan->user->name ?? 'N/A';
            return $activity;
        });
    }

    public function headings(): array
    {
        return [
           [
            ['DEPENDENCIA: ' . $this->dependencyName],
            ['FUNCIONARIO: ' .  $this->userName],
            ],
            [],
            [
            'DEPENDENCIA',
            'Nº',
            'TAREA / ACTIVIDAD',
            'INDICADOR',
            'META',
            'ARTICULACIÓN',
            'DESCRIPCIÓN ARTICULACIÓN',
            'INVOLUCRADOS',
            'FECHA PREVISTA',
            'FECHA ESTIMADA',
            'CRONOGRAMA MENSUAL',
            'FECHA CUMPLIMIENTO',
            'EVIDENCIAS'
            ]
        ];
    }

    public function map($activity): array
    {
        return [
           
            'Responsable' => $activity->user_name,
            'Dependencia' => $activity->dependency_name, // Dependencia
            $activity->id,
            $activity->task,
            $activity->indicator ?? 'N/A',
            $activity->goal ?? 'N/A',
            $this->getArticulationTypes($activity),
            $activity->articulation_description ?? 'N/A',
            $activity->stakeholders ?? 'N/A',
            $activity->start_date ? $activity->start_date->format('d/m/Y') : 'N/A',
            $activity->estimated_date ? $activity->estimated_date->format('d/m/Y') : 'N/A',
            $this->getMonthlySchedule($activity),
            $activity->completion_date?->format('d/m/Y') ?? 'PENDIENTE',
            $this->formatEvidences($activity->evidences)
        ];
    }

    private function formatEvidences($evidences): string
    {
        if ($evidences === null) {
            return 'SIN EVIDENCIAS'; // Mensaje cuando es null
        }

        if (empty($evidences)) {
            return 'NO REGISTRADO'; // Mensaje cuando está vacío
        }

       

        // Si es string JSON
        if (is_string($evidences)) {
            $decoded = json_decode($evidences, true);
            return is_array($decoded)
                ? "EVIDENCIAS:\n• " . implode("\n• ", $decoded)
                : "EVIDENCIA: " . $evidences;
        }

        return 'FORMATO NO VÁLIDO'; // Mensaje para otros casos
    }


    private function getMonthlySchedule($activity): string
    {
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $field = "month_$i";
            if ($activity->$field) $months[] = "MES $i";
        }
        return $months ? implode(', ', $months) : 'NO PROGRAMADO';
    }

    private function getArticulationTypes($activity): string
    {
        $types = [];
        if ($activity->pa_articulation) $types[] = 'PA';
        if ($activity->pmpa_articulation) $types[] = 'PMPA';
        if ($activity->pma_articulation) $types[] = 'PMA';
        if ($activity->lc_articulation) $types[] = 'LC';
        if ($activity->other_articulation) $types[] = 'OTRO';

        return $types ? implode('/', $types) : 'N/A';
    }



    public function styles(Worksheet $sheet)
    {
        return [
            // Estilo para los títulos superiores
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['bold' => true]],
            3 => ['font' => ['bold' => true]],

            // Estilo para los encabezados de columnas (fila 5)
            3 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'color' => ['rgb' => 'D9D9D9']
                ]
            ],

            // Ajuste de texto para todas las celdas
            'A:G' => [
                'alignment' => [
                    'wrapText' => true,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP
                ]
            ]
        ];
    }

}
