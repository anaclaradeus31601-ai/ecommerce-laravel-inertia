<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_pedido',
        'gateway_pagamento',
        'status',
        'valor',
        'parcelas',
        'id_transacao_gateway',
        'codigo_autorizacao',
        'data_transacao',
        'data_confirmacao'
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'data_transacao' => 'date',
        'data_confirmacao' => 'date'
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'id_pedido');
    }
}