<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    use HasFactory;

    protected $fillable = [
        'produto_id',
        'user_id',
        'pedido_item_id',
        'nota',
        'titulo',
        'comentario',
        'status',
        'votos_uteis',
        'votos_inuteis',
        'data_aprovacao'
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pedidoItem()
    {
        return $this->belongsTo(PedidoItem::class);
    }

    public function fotos()
    {
        return $this->hasMany(AvaliacaoFoto::class);
    }

    public function votos()
    {
        return $this->hasMany(AvaliacaoVoto::class);
    }
}
