<h1>{{ $post->title }}</h1>

<p>{{ $post->content }}</p>

<p>
    By {{ $post->user->name }} |
    Category: {{ $post->category->name }}
</p>