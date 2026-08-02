<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\VariacaoAtributo;
use Dotenv\Validator;
use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use PhpParser\Node\Expr\AssignOp\Concat;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->input('search');

    $produtos = Produto::query()
        ->when($search, function ($query, $search) {
            $query->where('nome_produto', 'like', "%{$search}%")
                  ->orWhere('descricao', 'like', "%{$search}%");
        })
        ->get();

    return Inertia::render('Produtos/Index', [
        'produtos' => $produtos,
        'filters' => $request->only(['search']) // Devolve o termo para o input não apagar
    ]);
    }
    public function create(){
        return Inertia::render('Produtos/Create', [
            'categorias' => Categoria::all()
        ]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'nome_produto'      => 'required|string|max:255',
            'sku'               => 'required|string|unique:produtos,sku|max:50',
            'descricao'         => 'nullable|string',
            'descricao_curta'   => 'nullable|string|max:500',
            'preco_base'        => 'required|numeric|min:0',
            'preco_promocional' => 'nullable|numeric|min:0',
            'custo_medio'       => 'nullable|numeric|min:0',
            'estoque'           => 'required|integer|min:0',
            'estoque_minimo'    => 'nullable|integer|min:0',
            'gerenciar_estoque' => 'boolean',
            'baixa_estoque'     => 'boolean',
            'peso_kg'           => 'nullable|numeric|min:0',
            'comprimento_cm'    => 'nullable|numeric|min:0',
            'largura_cm'        => 'nullable|numeric|min:0',
            'altura_cm'         => 'nullable|numeric|min:0',
            'disponivel'        => 'boolean',
            'destaque'          => 'boolean',
            'novidade'          => 'boolean',
            'mais_vendido'      => 'boolean',
            'visibilidade'      => 'nullable|string|in:PUBLICO,PRIVADO',
            'categoria_id'      => 'required|exists:categorias,id',
            'data_publicacao'   => 'nullable|date',
        ]);

        try {
            DB::beginTransaction();

            // Criar Produto
            $produto = Produto::create([
                'nome_produto'      => $validated['nome_produto'],
                'sku'               => $validated['sku'],
                'descricao'         => $validated['descricao'] ?? null,
                'descricao_curta'   => $validated['descricao_curta'] ?? null,
                'preco_base'        => $validated['preco_base'],
                'preco_promocional' => $validated['preco_promocional'] ?? null,
                'custo_medio'       => $validated['custo_medio'] ?? null,
                'estoque'           => $validated['estoque'],
                'estoque_minimo'    => $validated['estoque_minimo'] ?? 0,
                'gerenciar_estoque' => $validated['gerenciar_estoque'] ?? true,
                'baixa_estoque'     => $validated['baixa_estoque'] ?? true,
                'peso_kg'           => $validated['peso_kg'] ?? null,
                'comprimento_cm'    => $validated['comprimento_cm'] ?? null,
                'largura_cm'        => $validated['largura_cm'] ?? null,
                'altura_cm'         => $validated['altura_cm'] ?? null,
                'disponivel'        => $validated['disponivel'] ?? true,
                'destaque'          => $validated['destaque'] ?? false,
                'novidade'          => $validated['novidade'] ?? true,
                'mais_vendido'      => $validated['mais_vendido'] ?? false,
                'visibilidade'      => $validated['visibilidade'] ?? 'PUBLICO',
                'categoria_id'      => $validated['categoria_id'],
                'data_publicacao'   => $validated['data_publicacao'] ?? null,
                'slug'              => Str::slug($validated['nome_produto']) . '-' . uniqid(),
            ]);

            DB::commit();

            return redirect()->route('produtos.index')->with('success', 'Produto criado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Erro ao criar produto: ' . $e->getMessage()]);
        }
    }


    public function edit(Produto $produto){
        return Inertia::render('Produtos/Edit', [
            'produto' => $produto,
            'categorias' => \App\Models\Categoria::all() 
        ]);
    }


    public function update(Request $request, $id)
{
    // Busca o produto
    $produto = Produto::findOrFail($id);
    
    // Validação completa dos dados
    $validated = $request->validate([
        'nome_produto' => 'required|string|max:255',
        'sku' => 'required|string|unique:produtos,sku,' . $produto->id . '|max:50',
        'descricao' => 'nullable|string',
        'descricao_curta' => 'nullable|string|max:500',
        'preco_base' => 'required|numeric|min:0',
        'preco_promocional' => 'nullable|numeric|min:0',
        'custo_medio' => 'nullable|numeric|min:0',
        'estoque' => 'required|integer|min:0',
        'estoque_minimo' => 'nullable|integer|min:0',
        'gerenciar_estoque' => 'boolean',
        'baixa_estoque' => 'boolean',
        'peso_kg' => 'nullable|numeric|min:0',
        'comprimento_cm' => 'nullable|numeric|min:0',
        'largura_cm' => 'nullable|numeric|min:0',
        'altura_cm' => 'nullable|numeric|min:0',
        'disponivel' => 'boolean',
        'destaque' => 'boolean',
        'novidade' => 'boolean',
        'mais_vendido' => 'boolean',
        'visibilidade' => 'required|in:PUBLICO,PRIVADO,RASCUNHO',
        'categoria_id' => 'required|exists:categorias,id',
        'data_publicacao' => 'nullable|date',
    ]);

    try {
        DB::beginTransaction();

        // Atualiza o produto
        $produto->update([
            'nome_produto' => $validated['nome_produto'],
            'sku' => $validated['sku'],
            'descricao' => $validated['descricao'] ?? null,
            'descricao_curta' => $validated['descricao_curta'] ?? null,
            'preco_base' => $validated['preco_base'],
            'preco_promocional' => $validated['preco_promocional'] ?? null,
            'custo_medio' => $validated['custo_medio'] ?? null,
            'estoque' => $validated['estoque'],
            'estoque_minimo' => $validated['estoque_minimo'] ?? 5,
            'gerenciar_estoque' => $validated['gerenciar_estoque'] ?? true,
            'baixa_estoque' => $validated['baixa_estoque'] ?? true,
            'peso_kg' => $validated['peso_kg'] ?? null,
            'comprimento_cm' => $validated['comprimento_cm'] ?? null,
            'largura_cm' => $validated['largura_cm'] ?? null,
            'altura_cm' => $validated['altura_cm'] ?? null,
            'disponivel' => $validated['disponivel'] ?? true,
            'destaque' => $validated['destaque'] ?? false,
            'novidade' => $validated['novidade'] ?? true,
            'mais_vendido' => $validated['mais_vendido'] ?? false,
            'visibilidade' => $validated['visibilidade'] ?? 'PUBLICO',
            'categoria_id' => $validated['categoria_id'],
            'data_publicacao' => $validated['data_publicacao'] ?? $produto->data_publicacao,
        ]);

        // Atualizar variações apenas se existirem na requisição
        if ($request->has('variacoes') && is_array($request->variacoes)) {
            // Primeiro, obter IDs de variações enviadas
            $variacaoIds = [];
            
            foreach ($request->variacoes as $varData) {
                $variacao = $produto->variacoes()->updateOrCreate(
                    ['id' => $varData['id'] ?? null],
                    [
                        'sku_variacao' => $varData['sku_variacao'] ?? null,
                        'preco_adicional' => $varData['preco_adicional'] ?? 0,
                        'estoque' => $varData['estoque'] ?? 0,
                        'ativa' => $varData['ativa'] ?? true,
                        'descricao_variacao' => $varData['descricao_variacao'] ?? 'Variação padrão',
                    ]
                );
                
                $variacaoIds[] = $variacao->id;
                
                // Atualizar atributos se existirem
                if (!empty($varData['atributos']) && is_array($varData['atributos'])) {
                    foreach ($varData['atributos'] as $atrib) {
                        \App\Models\VariacaoAtributo::updateOrCreate(
                            [
                                'variacao_id' => $variacao->id,
                                'atributo_id' => $atrib['atributo_id'],
                            ],
                            ['valor_atributo' => $atrib['valor']]
                        );
                    }
                }
            }
            
            // Remover variações que não estão mais na lista
            if (!empty($variacaoIds)) {
                $produto->variacoes()
                    ->whereNotIn('id', $variacaoIds)
                    ->delete();
            }
        }

        DB::commit();

        return redirect()->route('produtos.index')
            ->with('success', 'Produto atualizado com sucesso!');

    } catch (\Exception $e) {
        DB::rollBack();
        
        return back()
            ->withInput()
            ->withErrors(['error' => 'Erro ao atualizar produto: ' . $e->getMessage()]);
    }
}

    public function show($id){
        $produto = Produto::findOrFail($id);
        return Inertia::render('Produtos/Show', [
        'produto' => $produto,
    ]);

    }
    public function destroy(Produto $produto){
        $produto->delete();
        return redirect()->back()->with('message', 'Produto deletado com sucesso!');
    }



}
