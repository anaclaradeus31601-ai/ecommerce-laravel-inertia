<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvaliacaoFoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'avaliacao_id',
        'url_foto',
        'ordem'
    ];

    public function avaliacao()
    {
        return $this->belongsTo(Avaliacao::class);
    }
}