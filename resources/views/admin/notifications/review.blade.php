<div class="bg-yellow-50 p-4 rounded-lg mb-4">
    <div class="flex items-center">
        <x-icon name="eye" class="text-yellow-500 mr-3"/>
        <div>
            <p class="font-medium">{{ $notification->data['message'] }}</p>
            <p class="text-sm text-gray-500">
                {{ $notification->created_at->diffForHumans() }}
            </p>
        </div>
    </div>
    <div class="mt-2 flex space-x-2">
        <a href="{{ $notification->data['url'] }}" class="btn btn-warning btn-sm">
            Revisar
        </a>
    </div>
</div>