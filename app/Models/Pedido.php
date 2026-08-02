<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_pedido',
        'user_id',
        'status',
        'endereco_entrega_json',
        'endereco_cobranca_json',
        'subtotal',
        'desconto',
        'frete',
        'total',
        'metodo_pagamento',
        'parcelas',
        'codigo_rastreio',
        'transportadora',
        'data_pedido',
        'data_pagamento',
        'data_envio',
        'data_entrega',
        'data_cancelamento',
        'observacoes',
        'nota_fiscal_url'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'desconto' => 'decimal:2',
        'frete' => 'decimal:2',
        'total' => 'decimal:2',
        'data_pedido' => 'datetime',
        'data_pagamento' => 'datetime',
        'data_envio' => 'datetime',
        'data_entrega' => 'datetime',
        'data_cancelamento' => 'datetime',
        'endereco_entrega_json' => 'array',
        'endereco_cobranca_json' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function itens()
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class, 'id_pedido');
    }

    public function cupomUsos()
    {
        return $this->hasMany(CupomUso::class);
    }
}