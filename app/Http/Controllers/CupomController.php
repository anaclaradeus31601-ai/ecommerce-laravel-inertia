<?php

namespace App\Http\Controllers;

use App\Models\Cupom;
use Illuminate\Http\Request;

class CupomController extends Controller
{
    public function index()
    {
        $cupons = Cupom::latest()->paginate(20);
        return response()->json($cupons);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|string|unique:cupoms',
            'descricao' => 'required|string|max:255',
            'tipo_desconto' => 'required|in:PORCENTAGEM,VALOR_FIXO',
            'valor_desconto' => 'required|numeric|min:0',
            'valor_minimo' => 'required|numeric|min:0',
            'quantidade_total' => 'nullable|integer|min:1',
            'uso_por_cliente' => 'integer|min:1',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after:data_inicio',
            'ativo' => 'boolean'
        ]);

        $cupom = Cupom::create($validated);
        
        return response()->json($cupom, 201);
    }

    public function validar(Request $request)
    {
        $validated = $request->validate([
            'codigo' => 'required|string',
            'valor_carrinho' => 'required|numeric|min:0'
        ]);

        $cupom = Cupom::where('codigo', $validated['codigo'])->first();
        
        if (!$cupom) {
            return response()->json(['valido' => false, 'mensagem' => 'Cupom inválido']);
        }
        
        if (!$cupom->estaValido()) {
            return response()->json(['valido' => false, 'mensagem' => 'Cupom expirado ou inativo']);
        }
        
        if ($validated['valor_carrinho'] < $cupom->valor_minimo) {
            return response()->json([
                'valido' => false, 
                'mensagem' => 'Valor mínimo não atingido. Mínimo: R$ ' . number_format($cupom->valor_minimo, 2, ',', '.')
            ]);
        }
        
        // Calcular desconto
        if ($cupom->tipo_desconto === 'PORCENTAGEM') {
            $desconto = ($validated['valor_carrinho'] * $cupom->valor_desconto) / 100;
            if ($desconto > $validated['valor_carrinho']) {
                $desconto = $validated['valor_carrinho'];
            }
        } else {
            $desconto = $cupom->valor_desconto;
            if ($desconto > $validated['valor_carrinho']) {
                $desconto = $validated['valor_carrinho'];
            }
        }
        
        return response()->json([
            'valido' => true,
            'cupom' => $cupom,
            'desconto' => $desconto
        ]);
    }

    public function show($id)
    {
        $cupom = Cupom::with('usos')->findOrFail($id);
        return response()->json($cupom);
    }

    public function update(Request $request, $id)
    {
        $cupom = Cupom::findOrFail($id);
        
        $validated = $request->validate([
            'codigo' => 'string|unique:cupoms,codigo,' . $cupom->id,
            'descricao' => 'string|max:255',
            'tipo_desconto' => 'in:PORCENTAGEM,VALOR_FIXO',
            'valor_desconto' => 'numeric|min:0',
            'valor_minimo' => 'numeric|min:0',
            'quantidade_total' => 'nullable|integer|min:1',
            'uso_por_cliente' => 'integer|min:1',
            'data_inicio' => 'date',
            'data_fim' => 'date|after:data_inicio',
            'ativo' => 'boolean'
        ]);

        $cupom->update($validated);
        
        return response()->json($cupom);
    }

    public function destroy($id)
    {
        $cupom = Cupom::findOrFail($id);
        
        if ($cupom->usos()->exists()) {
            return response()->json(['error' => 'Não é possível excluir cupom com usos registrados'], 400);
        }
        
        $cupom->delete();
        
        return response()->json(['message' => 'Cupom excluído com sucesso']);
    }
}