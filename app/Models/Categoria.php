<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'slug',
        'descricao',
        'imagem_url',
        'categoria_pai_id',
        'ordem',
        'ativa'
    ];

    public function parent()
    {
        return $this->belongsTo(Categoria::class, 'categoria_pai_id');
    }

    public function children()
    {
        return $this->hasMany(Categoria::class, 'categoria_pai_id');
    }

    public function produtos()
    {
        return $this->hasMany(Produto::class);
    }
}
