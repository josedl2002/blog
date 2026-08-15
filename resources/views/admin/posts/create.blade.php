@extends('layouts.admin')

@section('title', 'Nuevo post — Administración')
@section('header', 'Nuevo post')

@section('content')
    <div class="mx-auto max-w-3xl">
        @include('admin.posts._form', [
            'action' => route('admin.posts.store'),
            'submitLabel' => 'Crear post',
        ])
    </div>
@endsection
