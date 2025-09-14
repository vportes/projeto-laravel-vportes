@extends('layouts.app')
@section('title', 'Novo Produto')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Criar Produto</h1>
        <a href="{{ route('produtos.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Voltar</a>
    </div>
    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @include('produtos._form')
    </form>
@endsection
