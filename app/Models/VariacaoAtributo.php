<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VariacaoAtributo extends Model
{

    protected $table = 'variacao_atributo'; // Importante se o Laravel não adivinhar o nome
    protected $fillable = ['variacao_id', 'atributo_id', 'valor_atributo'];

    public function variacao() {
        return $this->belongsTo(Variacao::class, 'variacao_id');
    }

    public function atributo() {
        return $this->belongsTo(Atributo::class, 'atributo_id');
    }
}
