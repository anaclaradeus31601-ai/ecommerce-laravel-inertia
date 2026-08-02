<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CupomUso extends Model
{
    use HasFactory;

    protected $fillable = [
        'cupom_id',
        'user_id',
        'pedido_id',
        'valor_desconto_aplicado',
        'data_uso'
    ];

    protected $casts = [
        'valor_desconto_aplicado' => 'decimal:2',
        'data_uso' => 'datetime'
    ];

    public function cupom()
    {
        return $this->belongsTo(Cupom::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
}