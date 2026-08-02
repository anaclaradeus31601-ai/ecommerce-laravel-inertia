<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdutoAtributo extends Model
{
    use HasFactory;

    protected $fillable = [
        'produto_id',
        'atributo_id',
        'valor'
    ];

    protected $table = 'produto_atributo';

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    public function atributo()
    {
        return $this->belongsTo(Atributo::class);
    }
}