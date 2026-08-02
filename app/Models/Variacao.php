<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\VariacaoAtributo;

class Variacao extends Model
{
    protected $table = 'variacaos'; 

    protected $fillable = [
        'produto_id', 
        'sku_variacao', 
        'descricao_variacao', 
        'preco_adicional', 
        'estoque', 
        'imagem_url', 
        'ativa'
    ];

   // Relacionamento com o Pai
    public function produto() {
        return $this->belongsTo(Produto::class, 'produto_id');
    }

    // Relacionamento com a tabela de ligação (Model VariacaoAtributo)
    public function variacaoAtributos() {
        return $this->hasMany(variacaoAtributo::class, 'variacao_id');
    }
}
