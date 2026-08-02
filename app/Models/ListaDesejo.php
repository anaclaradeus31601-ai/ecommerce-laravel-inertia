<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListaDesejo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nome_lista',
        'publica'
    ];

    protected $casts = [
        'publica' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function itens()
    {
        return $this->hasMany(ListaDesejoItem::class, 'lista_id');
    }

    public function produtos()
    {
        return $this->belongsToMany(Produto::class, 'lista_desejos_itens', 'lista_id', 'produto_id');
    }
}