<x-mail::message>
# Actividad Completada

La actividad **{{ $activity->name }}** ha sido marcada como finalizada.

<x-mail::button :url="route('admin.activities.show', $activity)">
Ver Actividad
</x-mail::button>

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>