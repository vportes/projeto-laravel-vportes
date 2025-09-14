@php
    $isEdit = isset($produto);
@endphp

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 p-3 rounded mb-4">
        <strong>Existem erros no formulário:</strong>
        <ul class="mt-2 list-disc pl-6">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nome</label>
            <input type="text" name="nome" value="{{ old('nome', $produto->nome ?? '') }}" class="w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Preço (R$)</label>
            <input type="number" step="0.01" name="preco" value="{{ old('preco', $produto->preco ?? '0.00') }}" class="w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Data de lançamento</label>
            <input type="date" name="data_lancamento" value="{{ old('data_lancamento', isset($produto) && $produto->data_lancamento ? $produto->data_lancamento->format('Y-m-d') : '') }}" class="w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="ativo" name="ativo" value="1" {{ old('ativo', $produto->ativo ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <label for="ativo" class="text-sm font-medium text-slate-700">Ativo</label>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Descrição</label>
        <textarea name="descricao" rows="4" class="w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('descricao', $produto->descricao ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Imagem do produto</label>
        <input type="file" name="imagem" accept="image/*" class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-blue-700 hover:file:bg-blue-100">
        @if($isEdit && !empty($produto->image_path))
            <div class="mt-3">
                <p class="text-xs text-slate-500 mb-1">Pré-visualização atual:</p>
                <img src="{{ asset('storage/'.$produto->image_path) }}" alt="Imagem do produto" class="h-28 w-28 rounded-lg object-cover border border-slate-200">
            </div>
        @endif
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">{{ $isEdit ? 'Salvar' : 'Criar' }}</button>
        <a href="{{ route('produtos.index') }}" class="px-4 py-2 rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50">Cancelar</a>
    </div>
</div>
