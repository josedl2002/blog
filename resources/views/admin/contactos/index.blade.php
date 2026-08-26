@extends('layouts.admin')

@section('title', 'Contactos — Administración')
@section('header', 'Contactos')
@section('header_sub', 'Gestiona los mensajes del formulario de contacto.')

@section('content')
    @include('admin.contactos.partials.listing')
@endsection