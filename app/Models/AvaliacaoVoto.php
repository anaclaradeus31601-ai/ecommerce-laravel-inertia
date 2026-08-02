<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvaliacaoVoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'avaliacao_id',
        'user_id',
        'util'
    ];

    protected $casts = [
        'util' => 'boolean'
    ];

    public function avaliacao()
    {
        return $this->belongsTo(Avaliacao::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}