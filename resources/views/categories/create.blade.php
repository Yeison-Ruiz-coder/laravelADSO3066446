<form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Nombre:</label>
    <input type="text" name="name"><br>

    <label>Imagen:</label>
    <input type="file" name="image"><br>

    <button type="submit">Guardar</button>
</form>
