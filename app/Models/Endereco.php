<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cupom extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'descricao',
        'tipo_desconto',
        'valor_desconto',
        'valor_minimo',
        'quantidade_total',
        'quantidade_usada',
        'uso_por_cliente',
        'data_fim',
        'data_inicio',
        'ativo'
    ];

    protected $casts = [
        'valor_desconto' => 'decimal:2',
        'valor_minimo' => 'decimal:2',
        'ativo' => 'boolean',
        'data_inicio' => 'date',
        'data_fim' => 'date'
    ];

    public function usos()
    {
        return $this->hasMany(CupomUso::class);
    }

    public function estaValido()
    {
        return $this->ativo && 
               now()->between($this->data_inicio, $this->data_fim) &&
               (!$this->quantidade_total || $this->quantidade_usada < $this->quantidade_total);
    }
}