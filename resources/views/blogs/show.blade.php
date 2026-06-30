<x-guest-layout>
    <div class="max-w-4xl mx-auto p-8">

        <!-- Blog Image -->
        <img
            src="{{ asset('images/' . $blog->image) }}"
            alt="{{ $blog->title }}"
            class="w-full h-96 object-cover rounded-lg shadow-md">

        <!-- Blog Title -->
        <h1 class="text-4xl font-bold mt-6">
            {{ $blog->title }}
        </h1>

        <!-- Blog Content -->
        <div class="mt-4 text-lg text-gray-700 leading-relaxed">
            {{ $blog->content }}
        </div>

        <!-- Buttons -->
        <div class="mt-8 flex gap-3">
            <a href="{{ route('blogs.index') }}"
                class="bg-gray-600 text-white px-5 py-2 rounded hover:bg-gray-700">
                Back
            </a>

            <a href="{{ route('blogs.edit', $blog->id) }}"
                class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Edit
            </a>
        </div>

    </div>
</x-guest-layout>