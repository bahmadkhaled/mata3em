@extends('layouts.admin')
@section('title', 'Edit post')
@section('content')
    @include('admin.blog._form', ['post' => $post, 'action' => route('admin.blog.update', $post), 'method' => 'PATCH'])
@endsection
