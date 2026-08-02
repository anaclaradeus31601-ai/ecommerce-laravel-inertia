<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarrinhoItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'carrinho_id',
        'produto_id',
        'variacao_id',
        'quantidade',
        'preco_unitario',
        'data_adicao'
    ];

    protected $casts = [
        'data_adicao' => 'date',
        'preco_unitario' => 'decimal:2'
    ];

    public function carrinho()
    {
        return $this->belongsTo(Carrinho::class);
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    public function variacao()
    {
        return $this->belongsTo(Variacao::class);
    }

    public function getSubtotalAttribute()
    {
        return $this->quantidade * $this->preco_unitario;
    }
}