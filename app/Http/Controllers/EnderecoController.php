<?php

namespace App\Http\Controllers;

use App\Models\Endereco;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnderecoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $enderecos = Endereco::where('user_id', $user->id)->get();
        return response()->json($enderecos);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'tipo' => 'required|in:RESIDENCIAL,COMERCIAL,ENTREGA,COBRANCA',
            'apelido' => 'required|string|max:255',
            'destinatario' => 'nullable|string|max:255',
            'telefone_contato' => 'nullable|string|max:20',
            'principal' => 'boolean',
            'rua' => 'required|string|max:255',
            'numero' => 'required|string|max:10',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'required|string|max:255',
            'cidade' => 'required|string|max:255',
            'estado' => 'required|string|size:2',
            'cep' => 'required|string|max:10'
        ]);

        // Se for principal, desmarca outros
        if ($validated['principal'] ?? false) {
            Endereco::where('user_id', $user->id)
                ->where('tipo', $validated['tipo'])
                ->update(['principal' => false]);
        }

        $endereco = Endereco::create(array_merge($validated, ['user_id' => $user->id]));
        
        return response()->json($endereco, 201);
    }

    public function show($id)
    {
        $user = Auth::user();
        $endereco = Endereco::where('user_id', $user->id)->findOrFail($id);
        return response()->json($endereco);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $endereco = Endereco::where('user_id', $user->id)->findOrFail($id);
        
        $validated = $request->validate([
            'tipo' => 'in:RESIDENCIAL,COMERCIAL,ENTREGA,COBRANCA',
            'apelido' => 'string|max:255',
            'destinatario' => 'nullable|string|max:255',
            'telefone_contato' => 'nullable|string|max:20',
            'principal' => 'boolean',
            'rua' => 'string|max:255',
            'numero' => 'string|max:10',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'string|max:255',
            'cidade' => 'string|max:255',
            'estado' => 'string|size:2',
            'cep' => 'string|max:10'
        ]);

        // Se for principal, desmarca outros do mesmo tipo
        if ($validated['principal'] ?? false) {
            Endereco::where('user_id', $user->id)
                ->where('tipo', $validated['tipo'] ?? $endereco->tipo)
                ->where('id', '!=', $endereco->id)
                ->update(['principal' => false]);
        }

        $endereco->update($validated);
        
        return response()->json($endereco);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $endereco = Endereco::where('user_id', $user->id)->findOrFail($id);
        
        $endereco->delete();
        
        return response()->json(['message' => 'Endereço excluído com sucesso']);
    }

    public function definirPrincipal($id)
    {
        $user = Auth::user();
        $endereco = Endereco::where('user_id', $user->id)->findOrFail($id);
        
        // Desmarca outros do mesmo tipo
        Endereco::where('user_id', $user->id)
            ->where('tipo', $endereco->tipo)
            ->update(['principal' => false]);
            
        $endereco->update(['principal' => true]);
        
        return response()->json(['message' => 'Endereço definido como principal']);
    }
}