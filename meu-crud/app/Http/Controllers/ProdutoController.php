<?php


namespace App\Http\Controllers;


use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;


class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}


class ProdutoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

    }



    public function index()
    {
        $produtos = Produto::orderBy('created_at', 'desc')->paginate(10);
        return view('produtos.index', compact('produtos'));
    }




    public function create()
    {
        return view('produtos.create');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'data_lancamento' => 'nullable|date',
            'ativo' => 'sometimes|boolean',
            'imagem' => 'nullable|image|max:2048', // até 2MB
        ]);

        // Garantir que checkbox envie 0 quando não marcado
        $data['ativo'] = $request->has('ativo') ? (bool) $request->input('ativo') : false;

        // Upload da imagem (se houver)
        if ($request->hasFile('imagem')) {
            $data['image_path'] = $request->file('imagem')->store('produtos', 'public');
        }

        $produto = Produto::create($data);

        return redirect()->route('produtos.show', $produto)->with('success', 'Produto criado com sucesso.');
    }



    public function show(Produto $produto)
    {
        return view('produtos.show', compact('produto'));
    }

    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    public function update(Request $request, Produto $produto)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'data_lancamento' => 'nullable|date',
            'ativo' => 'sometimes|boolean',
            'imagem' => 'nullable|image|max:2048',
        ]);

        $data['ativo'] = $request->has('ativo') ? (bool) $request->input('ativo') : false;

        // Se enviou nova imagem, apaga a antiga e salva a nova
        if ($request->hasFile('imagem')) {
            if ($produto->image_path && Storage::disk('public')->exists($produto->image_path)) {
                Storage::disk('public')->delete($produto->image_path);
            }
            $data['image_path'] = $request->file('imagem')->store('produtos', 'public');
        }

        $produto->update($data);

        return redirect()->route('produtos.show', $produto)->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Produto $produto)
    {
        // Remover imagem do disco, se existir
        if ($produto->image_path && Storage::disk('public')->exists($produto->image_path)) {
            Storage::disk('public')->delete($produto->image_path);
        }

        $produto->delete();
        return redirect()->route('produtos.index')->with('success', 'Produto apagado com sucesso.');
    }
}

