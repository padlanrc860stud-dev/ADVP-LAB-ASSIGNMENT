<x-guest-layout>
    <div class="p-8">
        @if(session('success'))
<div
    id="success-message"
    class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
    {{ session('success') }}
</div>

<script>
setTimeout(function () {
    const message = document.getElementById('success-message');
    if (message) {
        message.style.display = 'none';
    }
}, 3000);
</script>
@endif
        <div class="m-6">
            <a href="{{route('blogs.create') }}" class="">Create Blog</a>
        </div>
        

<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    ID
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    IMAGE
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    TITLE
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    CONTENT
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($blogs as $blog)
            <tr class="bg-neutral-primary border-b border-default">
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{$blog->id}}
                </th>
                <td class="px-6 py-4">
                    <img src="{{ asset('images/'. $blog->image) }}" alt="{{$blog->title}}">
                </td>
                <td class="px-6 py-4">
                    {{$blog->title}}
                </td>
                <td class="px-6 py-4">
                    {{$blog->content}}
                </td>
                <td class="px-6 py-4 flex gap-2">
                <a href="{{ route('blogs.edit', $blog->id) }}" class="border border-blue-600 p-2 rounded-lg bg-blue-600 text-white">EDIT</a>
                <form action="{{ route('blogs.destroy', $blog->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="border border-red600 p-2 rounded-lg bg-red-600 text white">Delete</button>
                </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

    </div>
</x-guest-layout>