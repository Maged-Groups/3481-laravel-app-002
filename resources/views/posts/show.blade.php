@extends('layout.app')

@section('page-title', $post->title)

<a href="{{ route('posts.index') }}">Back to posts</a>
<hr>

@section('page-content')
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->body }}</p>
@endsection
