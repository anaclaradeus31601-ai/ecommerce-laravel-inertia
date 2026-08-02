<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Carrinho;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PedidoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->tipo === 'administrador') {
            $pedidos = Pedido::with(['user', 'itens'])->latest()->paginate(20);
        } else {
            $pedidos = Pedido::where('user_id', $user->id)
                ->with(['user', 'itens'])
                ->latest()
                ->paginate(20);
        }
        
        return response()->json($pedidos);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'endereco_entrega_json' => 'required|array',
            'endereco_cobranca_json' => 'nullable|array',
            'metodo_pagamento' => 'required|in:CARTAO,BOLETO,PIX,TRANSFERENCIA,DINHEIRO',
            'parcelas' => 'nullable|integer|min:1',
            'observacoes' => 'nullable|string'
        ]);

        $user = Auth::user();
        $sessaoId = session()->getId();
        
        // Buscar carrinho
        $carrinho = Carrinho::where('sessao_id', $sessaoId)
            ->orWhere('user_id', $user->id)
            ->with('items.produto')
            ->first();
            
        if (!$carrinho || $carrinho->items->isEmpty()) {
            return response()->json(['error' => 'Carrinho vazio'], 400);
        }

        DB::beginTransaction();
        try {
            // Calcular totais
            $subtotal = $carrinho->items->sum(function ($item) {
                return $item->quantidade * $item->preco_unitario;
            });
            
            $frete = $request->input('frete', 0);
            $desconto = $request->input('desconto', 0);
            $total = $subtotal + $frete - $desconto;

            // Criar pedido
            $pedido = Pedido::create([
                'numero_pedido' => 'PED' . now()->format('Ymd') . Str::random(6),
                'user_id' => $user->id,
                'status' => 'PENDENTE',
                'endereco_entrega_json' => $validated['endereco_entrega_json'],
                'endereco_cobranca_json' => $validated['endereco_cobranca_json'] ?? $validated['endereco_entrega_json'],
                'subtotal' => $subtotal,
                'desconto' => $desconto,
                'frete' => $frete,
                'total' => $total,
                'metodo_pagamento' => $validated['metodo_pagamento'],
                'parcelas' => $validated['parcelas'] ?? 1,
                'data_pedido' => now(),
                'observacoes' => $validated['observacoes'] ?? null
            ]);

            // Criar itens do pedido
            foreach ($carrinho->items as $item) {
                PedidoItem::create([
                    'pedido_id' => $pedido->id,
                    'produto_id' => $item->produto_id,
                    'variacao_id' => $item->variacao_id,
                    'nome_produto' => $item->produto->nome_produto,
                    'sku' => $item->produto->sku,
                    'quantidade' => $item->quantidade,
                    'preco_unitario' => $item->preco_unitario
                ]);
                
                // Atualizar estoque (simplificado)
                if ($item->produto->gerenciar_estoque) {
                    $item->produto->decrement('estoque', $item->quantidade);
                }
            }

            // Limpar carrinho
            $carrinho->items()->delete();
            $carrinho->delete();

            DB::commit();
            
            return response()->json([
                'message' => 'Pedido criado com sucesso!',
                'pedido' => $pedido->load('itens')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Erro ao criar pedido: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        
        $pedido = Pedido::with(['user', 'itens.produto', 'pagamentos'])->findOrFail($id);
        
        if ($user->tipo !== 'administrador' && $pedido->user_id !== $user->id) {
            return response()->json(['error' => 'Não autorizado'], 403);
        }
        
        return response()->json($pedido);
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        
        if ($user->tipo !== 'administrador') {
            return response()->json(['error' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:PENDENTE,AGUARDANDO_PAGAMENTO,PAGAMENTO_ANALISE,PAGO,PROCESSANDO,ENVIADO,ENTREGUE,CANCELADO,REEMBOLSADO,CHARGEBACK',
            'codigo_rastreio' => 'nullable|string',
            'transportadora' => 'nullable|string'
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->update($validated);
        
        return response()->json(['message' => 'Status atualizado', 'pedido' => $pedido]);
    }

    public function meusPedidos()
    {
        $user = Auth::user();
        
        $pedidos = Pedido::where('user_id', $user->id)
            ->with('itens.produto')
            ->latest()
            ->paginate(10);
            
        return response()->json($pedidos);
    }
}   