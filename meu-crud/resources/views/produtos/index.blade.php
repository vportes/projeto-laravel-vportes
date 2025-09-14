@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Produtos</h1>
        <a href="{{ route('produtos.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2z"/></svg>
            Novo Produto
        </a>
    </div>

    @if($produtos->isEmpty())
        <div class="rounded-md border border-slate-200 bg-white p-6 text-slate-600">
            Nenhum produto encontrado. Crie o primeiro produto.
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50">
                <tr class="text-left text-slate-600">
                    <th class="px-4 py-3 w-16">Imagem</th>
                    <th class="px-4 py-3">Nome</th>
                    <th class="px-4 py-3">Preço</th>
                    <th class="px-4 py-3">Lançamento</th>
                    <th class="px-4 py-3">Ativo</th>
                    <th class="px-4 py-3 text-right">Ações</th>
                </tr>
                </thead>
                <tbody>
                @foreach($produtos as $produto)
                    <tr class="border-t">
                        <td class="px-4 py-2 w-16">
                            @if($produto->image_path)
                                <img src="{{ asset('storage/'.$produto->image_path) }}" alt=""
                                     class="h-[48px] w-[48px] rounded object-cover border border-slate-200">
                            @else
                                <div class="h-[48px] w-[48px] rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400">—</div>
                            @endif
                        </td>
                        <td class="px-4 py-2 font-medium text-slate-900">{{ $produto->nome }}</td>
                        <td class="px-4 py-2">R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ optional($produto->data_lancamento)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $produto->ativo ? 'bg-green-50 text-green-700 ring-1 ring-green-200' : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200' }}">
                                {{ $produto->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('produtos.show', $produto) }}" class="px-2 py-1.5 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50">Ver</a>
                                <a href="{{ route('produtos.edit', $produto) }}" class="px-2 py-1.5 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50">Editar</a>
                                <form action="{{ route('produtos.destroy', $produto) }}" method="POST" onsubmit="return confirm('Confirma exclusão?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1.5 rounded-md bg-red-600 text-white hover:bg-red-700">Apagar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $produtos->links() }}
        </div>
    @endif
@endsection
