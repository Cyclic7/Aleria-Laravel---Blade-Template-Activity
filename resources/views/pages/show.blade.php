@extends('layouts.app')

@section('title', $page->title)

@section('content')
<div class="text-center">
    <h1>{{ $page->title }}</h1>
    <p>{{ $page->content }}</p>
</div>
@endsection
