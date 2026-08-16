@extends('layouts.admin')

@section('title', 'Posts — Administración')
@section('header', 'Posts')
@section('header_sub', 'Gestiona los artículos del blog.')

@section('content')
    @include('admin.posts.partials.listing')
@endsection