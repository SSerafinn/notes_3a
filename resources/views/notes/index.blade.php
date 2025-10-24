<x-layout>
    <x-slot:title>All Notes</x-slot:title>

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            My Notes
        </h1>
        <a href="/notes/create"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition-colors shadow-md">
            + New Note
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md mb-6 text-sm" role="alert">
            {{ session('success') }}
        </div>
    @elseif (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md mb-6 text-sm" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if ($notes->isEmpty())
        <div class="text-center py-16 bg-white border border-gray-200 rounded-lg shadow-sm">
            <p class="text-gray-500 text-lg mb-4">No notes yet. Create your first one!</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($notes as $note)
                <x-note-card :title="$note->title" :content="$note->content" :timestamp="$note->created_at->diffForHumans()">
                    <a href="/notes/{{ $note->id }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                        View →
                    </a>
                </x-note-card>
            @endforeach
        </div>
    @endif
</x-layout>
