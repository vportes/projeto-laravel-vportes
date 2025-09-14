<!-- resources/views/produtos/edit.blade.php -->
@extends('layouts.app')
@section('title', 'Editar Produto')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Editar Produto</h1>
        <a href="{{ route('produtos.show', $produto) }}" class="text-sm text-slate-600 hover:text-slate-900">Ver</a>
    </div>
    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        @include('produtos._form')
    </form>
@endsection
