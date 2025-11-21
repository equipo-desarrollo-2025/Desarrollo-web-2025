
<div class="bg-red-50 p-4 rounded-lg mb-4">
    <div class="flex items-center">
        <x-icon name="exclamation" class="text-red-500 mr-3"/>
        <div>
            <p class="font-medium">{{ $notification->data['message'] }}</p>
            <p class="text-sm text-gray-500">
                {{ $notification->created_at->diffForHumans() }}
            </p>
        </div>
    </div>
    <a href="{{ $notification->data['url'] }}" class="mt-2 inline-block text-sm text-red-600">
        Ver detalles
    </a>
</div>