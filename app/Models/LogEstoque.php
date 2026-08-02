<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogEstoque extends Model
{
    use HasFactory;

    protected $fillable = [
        'produto_id',
        'user_id',
        'pedido_id',
        'variacao_id',
        'tipo_movimento',
        'quantidade',
        'estoque_anterior',
        'estoque_atual',
        'motivo'
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    public function variacao()
    {
        return $this->belongsTo(Variacao::class);
    }
}