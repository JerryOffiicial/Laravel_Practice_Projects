<x-app-layout>
    <div class="max-w-3xl mx-auto py-10">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-3xl font-bold mb-6">All Posts</h1>

        @foreach ($posts as $post)
            <div class="mb-6 p-4 border rounded-lg shadow">

                <h2 class="text-xl font-semibold">
                    {{ $post->title }}
                </h2>

                <p class="text-gray-700 mt-2">
                    {{ $post->content }}
                </p>

                <small class="text-gray-500">
                    By {{ $post->user->name }} |
                    Category: {{ $post->category->name }}
                </small>

                <div class="mt-3 space-x-2">
                    <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:underline">
                        View
                    </a>

                    @can('update', $post)
                        <a href="{{ route('posts.edit', $post) }}">Edit</a>
                    @endcan

                    @can('delete', $post)
                        <form method="POST" action="{{ route('posts.destroy', $post) }}">
                            @csrf
                            @method('DELETE')
                            <button>Delete</button>
                        </form>
                    @endcan
                </div>

            </div>
        @endforeach

    </div>
</x-app-layout>
