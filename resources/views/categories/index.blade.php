<h1>Categorías</h1>

@foreach ($categories as $category)
    <h3>{{ $category->name }}</h3>
    @if ($category->image)
        <img src="{{ asset('storage/images/' . $category->image) }}" width="200">
    @endif
@endforeach
