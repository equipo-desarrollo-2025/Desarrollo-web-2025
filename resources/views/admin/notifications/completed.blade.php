<div class="bg-green-50 p-4 rounded-lg mb-4">
    <div class="flex items-center">
        <x-icon name="check-circle" class="text-green-500 mr-3"/>
        <div>
            <p class="font-medium">{{ $notification->data['message'] }}</p>
            <p class="text-sm text-gray-500">
                Completado el {{ $notification->created_at->format('d/m/Y') }}
            </p>
        </div>
    </div>
    <a href="{{ $notification->data['url'] }}" class="mt-2 inline-block text-sm text-green-600">
        Ver detalles
    </a>
</div>