@extends('layout.app')

@section('content')
<h1>{{ $post->title }}</h1>
<p><strong>Genre:</strong> {{ $post->genre }}</p>
<p><strong>Content:</strong> {{ $post->content }}</p>
<!-- <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary">Edit</a>
<form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Delete</button>
</form> -->
<a href="{{ url()->previous() }}" class="btn btn-secondary">
    Kembali
</a>
@endsection