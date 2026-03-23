<form method="POST" action="{{ route('posts.update', $post) }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $post->title }}">

    <textarea name="content">{{ $post->content }}</textarea>

    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ $post->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Update</button>
</form>