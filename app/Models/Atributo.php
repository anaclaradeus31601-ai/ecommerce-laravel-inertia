<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Atributo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome_atributo',
        'tipo',
        'visivel_variacao',
        'ordem'
    ];

    protected $casts = [
        'visivel_variacao' => 'boolean'
    ];

    public function variacoes()
    {
        return $this->belongsToMany(Variacao::class, 'variacao_atributo')
                    ->withPivot('valor_atributo')
                    ->withTimestamps();
    }

    public function produtos()
    {
        return $this->belongsToMany(Produto::class, 'produto_atributo')
                    ->withPivot('valor')
                    ->withTimestamps();
    }
}