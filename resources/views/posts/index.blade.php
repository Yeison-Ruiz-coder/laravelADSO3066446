<h1>Posts agrupados por categoría</h1>

@foreach ($categories as $category)
    <h2>{{ $category->name }}</h2>

    @forelse ($category->posts as $post)
        <div style="margin-bottom: 20px;">
            <h4>{{ $post->title }}</h4>
            <img src="{{ asset('storage/images/' . $post->image) }}" width="250"><br>
            <a href="{{ route('post.show', $post->id) }}">Ver</a> |
            <a href="{{ route('post.edit', $post->id) }}">Editar</a>
            <form action="{{ route('post.destroy', $post->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </div>
    @empty
        <p>No hay posts en esta categoría.</p>
    @endforelse

    <hr>
@endforeach
