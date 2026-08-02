<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListaDesejoItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'lista_id',
        'produto_id'
    ];

    public function lista()
    {
        return $this->belongsTo(ListaDesejo::class, 'lista_id');
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}