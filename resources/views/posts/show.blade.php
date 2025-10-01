<h1>Detalle del Post</h1>

<h3>{{ $post->title }}</h3>
<p>Categoría: {{ $post->category->name }}</p>
<img src="{{ asset('storage/images/' . $post->image) }}" width="400"><br>
<a href="{{ route('post.index') }}">Volver al listado</a>
