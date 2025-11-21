@if ($paginator->hasPages())
<div class="flex justify-end mt-6">
    <nav aria-label="Page navigation">
        <ul class="inline-flex items-center space-x-1 rounded-md text-sm shadow-sm">
            {{-- Anterior --}}
            @if ($paginator->onFirstPage())
                <li class="inline-flex items-center px-3 py-2 rounded-l-md bg-gray-100 text-gray-400 cursor-not-allowed">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <span>Anterior</span>
                </li>
            @else
                <li class="inline-flex items-center px-3 py-2 rounded-l-md bg-white text-blue-600 hover:bg-blue-50 cursor-pointer">
                    <a href="{{ $paginator->previousPageUrl() }}" class="flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        <span>Anterior</span>
                    </a>
                </li>
            @endif

            {{-- Números de página --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="inline-flex items-center px-3 py-2 bg-white text-gray-500">...</li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="inline-flex items-center px-3 py-2 bg-blue-600 text-white font-medium">
                                {{ $page }}
                            </li>
                        @else
                            <li class="inline-flex items-center px-3 py-2 bg-white text-blue-600 hover:bg-blue-50">
                                <a href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Siguiente --}}
            @if ($paginator->hasMorePages())
                <li class="inline-flex items-center px-3 py-2 rounded-r-md bg-white text-blue-600 hover:bg-blue-50 cursor-pointer">
                    <a href="{{ $paginator->nextPageUrl() }}" class="flex items-center">
                        <span>Siguiente</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </li>
            @else
                <li class="inline-flex items-center px-3 py-2 rounded-r-md bg-gray-100 text-gray-400 cursor-not-allowed">
                    <span>Siguiente</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </li>
            @endif
        </ul>
    </nav>
</div>
@endif