<h1>Crear nuevo Post</h1>

<form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Título:</label>
    <input type="text" name="title"><br>

    <label>Categoría:</label>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select><br>

    <label>Imagen:</label>
    <input type="file" name="image"><br>

    <button type="submit">Guardar</button>
</form>
