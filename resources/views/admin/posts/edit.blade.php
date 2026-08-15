@extends('layouts.admin')

@section('title', 'Editar post — Administración')
@section('header', 'Editar post')

@section('content')
    <div class="mx-auto max-w-3xl">
        @include('admin.posts._form', [
            'post' => $post,
            'action' => route('admin.posts.update', $post),
            'method' => 'PUT',
            'submitLabel' => 'Guardar cambios',
        ])
    </div>
@endsection
