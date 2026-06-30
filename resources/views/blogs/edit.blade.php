<x-guest-layout>
    <div class="p-8">
        <h1 class="text-2xl font-bold mb-6">Edit Blog</h1>

        <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Current Image -->
            <div class="mb-4">
                <label>Current Image</label><br>
                <img src="{{ asset('images/' . $blog->image) }}" width="200">
            </div>

            <!-- New Image -->
            <div class="mb-4">
                <label>New Image</label><br>
                <input type="file" name="image" class="border p-2 w-full">
            </div>

            <!-- Title -->
            <div class="mb-4">
                <label>Title</label><br>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $blog->title) }}"
                    class="border p-2 w-full">
            </div>

            <!-- Content -->
            <div class="mb-4">
                <label>Content</label><br>
                <textarea
                    name="content"
                    rows="5"
                    class="border p-2 w-full">{{ old('content', $blog->content) }}</textarea>
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Update Blog
            </button>

            <a
                href="{{ route('blogs.index') }}"
                class="bg-gray-600 text-white px-4 py-2 rounded">
                Cancel
            </a>
        </form>
    </div>
</x-guest-layout>