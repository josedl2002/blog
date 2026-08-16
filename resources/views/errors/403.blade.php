@extends('errors.layout')

@section('title', '403 — Acceso denegado')
@section('code', '403')
@section('message', 'No tienes permiso para ver esta página')
@section('description', (($exception ?? null)?->getMessage()) ?: 'Si crees que es un error, vuelve al inicio y prueba con otra página.')