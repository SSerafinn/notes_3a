<x-layout>
    <x-slot:title>{{ $notes->title }}</x-slot:title>

    <div class="max-w-4xl mx-auto">
        <a href="/notes" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm mb-6">
        ← Back to Notes
        </a>

        <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">
            <h1 class="text-4xl font-bold mb-4 text-gray-900">
            {{ $notes->title }}
            </h1>

            <div class="flex items-center gap-4 text-gray-500 text-sm mb-6 pb-6 border-b border-gray-100">
                <span>Created: {{ $notes->created_at->format('M d, Y') }}</span>
                <span>•</span>
                <span>Updated: {{ $notes->updated_at->diffForHumans() }}</span>
            </div>

            <div>
                <p class="text-gray-700 text-base leading-relaxed whitespace-pre-wrap">{{ $notes->content }}</p>
            </div>

            <div class="flex gap-3 mt-8 pt-6 border-t border-gray-100">
                <a href="/notes/{{ $notes->id }}/edit" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-md font-medium transition-colors border border-gray-300">
                Edit Note
                </a>

                <form method="POST" action="/notes/{{ $notes->id }}" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this note?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md font-medium transition-colors shadow-md">
                    Delete Note
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
