@extends('layouts.admin')
@section('title', 'New blog post')
@section('content')
    @include('admin.blog._form', ['post' => null, 'action' => route('admin.blog.store'), 'method' => 'POST'])
@endsection
