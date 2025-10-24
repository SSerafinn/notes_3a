<x-layout>
    <x-slot:title>Create Note</x-slot:title>
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg border border-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-gray-900">
            Create New Note
        </h1>

        <form method="POST" action="/notes/{{ $note->id }}">
            @csrf
            @method('PUT')
            <div>
                <label for="title" class="block text-sm font-medium mb-1 text-gray-700">Title</label>
                <input type="text" id="title" name="title" value="{{ $note->title }}" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="content" class="block text-sm font-medium mb-1 text-gray-700">Content</label>
                <textarea id="content" name="content" required rows="10"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 resize-none">{{ $note->content }}</textarea>
                @error('content')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition-colors shadow-md">
                    Save Note
                </button>
                <a href="/notes"
                    class="flex-1 text-center border border-gray-300 hover:bg-gray-100 text-gray-700 px-4 py-2 rounded-md font-medium transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layout>
