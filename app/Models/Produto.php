<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
    'sku',
    'nome_produto',
    'slug',
    'descricao',
    'descricao_curta',
    'preco_base',
    'preco_promocional',
    'custo_medio',
    'gerenciar_estoque',
    'estoque',
    'estoque_minimo',
    'baixa_estoque',
    'peso_kg',
    'comprimento_cm',
    'largura_cm',
    'altura_cm',
    'disponivel',
    'destaque',
    'novidade',
    'mais_vendido',
    'visibilidade',
    'data_publicacao',
    'categoria_id',
];


   public function variacoes() {
    return $this->hasMany(Variacao::class, 'produto_id');
   }

}
