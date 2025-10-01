<h1>Editar Post</h1>

<form action="{{ route('post.update', $post->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Título:</label>
    <input type="text" name="title" value="{{ $post->title }}"><br>

    <label>Categoría:</label>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select><br>

    <label>Imagen actual:</label><br>
    <img src="{{ asset('storage/images/' . $post->image) }}" width="300"><br>

    <label>Actualizar imagen:</label>
    <input type="file" name="image"><br>

    <button type="submit">Actualizar</button>
</form>
