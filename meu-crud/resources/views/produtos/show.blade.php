@extends('layouts.app')
@section('title', $produto->nome)

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">{{ $produto->nome }}</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('produtos.edit', $produto) }}" class="px-3 py-2 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50">Editar</a>
            <a href="{{ route('produtos.index') }}" class="px-3 py-2 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50">Voltar</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm text-center">
                @if($produto->image_path)
                    <img src="{{ asset('storage/'.$produto->image_path) }}" alt="Imagem de {{ $produto->nome }}"
                         class="mx-auto h-[160px] w-[160px] object-cover rounded-lg border border-slate-200">
                @else
                    <div class="mx-auto h-[160px] w-[160px] rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">
                        Sem imagem
                    </div>
                @endif
            </div>
        </div>
        <!-- ... existing code ... -->
        <div class="lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                <div>
                    <p class="text-sm text-slate-500">Preço</p>
                    <p class="text-lg font-semibold">R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Lançamento</p>
                    <p class="text-lg">{{ optional($produto->data_lancamento)->format('d/m/Y') ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Status</p>
                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $produto->ativo ? 'bg-green-50 text-green-700 ring-1 ring-green-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200' }}">
                        {{ $produto->ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Descrição</p>
                    <p class="text-slate-800 leading-7">{{ $produto->descricao ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
