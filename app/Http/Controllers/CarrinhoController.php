<?php

namespace App\Http\Controllers;

use App\Models\Carrinho;
use App\Models\CarrinhoItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CarrinhoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $sessaoId = session()->getId();
        
        $carrinho = Carrinho::where('sessao_id', $sessaoId)
            ->orWhere('user_id', $user?->id)
            ->with('items.produto')
            ->first();
            
        return response()->json($carrinho);
    }

    public function adicionarItem(Request $request)
    {
        $validated = $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'variacao_id' => 'nullable|exists:variacaos,id',
            'quantidade' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $sessaoId = session()->getId();
        
        // Buscar ou criar carrinho
        $carrinho = Carrinho::firstOrCreate(
            [
                'user_id' => $user?->id,
                'sessao_id' => $sessaoId
            ],
            [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]
        );

        // Buscar produto para pegar o preço
        $produto = \App\Models\Produto::find($validated['produto_id']);
        $preco = $produto->preco_promocional ?? $produto->preco_base;

        // Adicionar ou atualizar item
        $item = CarrinhoItem::updateOrCreate(
            [
                'carrinho_id' => $carrinho->id,
                'produto_id' => $validated['produto_id'],
                'variacao_id' => $validated['variacao_id']
            ],
            [
                'quantidade' => DB::raw('quantidade + ' . $validated['quantidade']),
                'preco_unitario' => $preco,
                'data_adicao' => now()
            ]
        );

        return response()->json($item->load('produto'));
    }

    public function removerItem($id)
    {
        $item = CarrinhoItem::findOrFail($id);
        $item->delete();
        
        return response()->json(['message' => 'Item removido do carrinho']);
    }

    public function atualizarQuantidade(Request $request, $id)
    {
        $validated = $request->validate([
            'quantidade' => 'required|integer|min:1'
        ]);

        $item = CarrinhoItem::findOrFail($id);
        $item->update(['quantidade' => $validated['quantidade']]);
        
        return response()->json($item);
    }

    public function limpar()
    {
        $user = Auth::user();
        $sessaoId = session()->getId();
        
        $carrinho = Carrinho::where('sessao_id', $sessaoId)
            ->orWhere('user_id', $user?->id)
            ->first();
            
        if ($carrinho) {
            $carrinho->items()->delete();
        }
        
        return response()->json(['message' => 'Carrinho limpo']);
    }
}