<div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm transition-shadow duration-200 hover:shadow-md hover:border-blue-300">
    <h3 class="text-lg font-semibold mb-1 text-gray-900">{{ $title }}</h3>
    <p class="text-gray-600 mb-3 line-clamp-3 text-sm">{{ $content }}</p>
    <div class="flex justify-between items-center pt-2 border-t border-gray-100">
        <small class="text-gray-400 text-xs">{{ $timestamp }}</small>
        {{ $slot }}
    </div>
</div>
