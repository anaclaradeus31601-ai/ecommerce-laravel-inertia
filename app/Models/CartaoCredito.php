<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartaoCredito extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'apelido',
        'ultimos_quatro',
        'bandeira',
        'token',
        'valido',
        'principal'
    ];

    protected $casts = [
        'valido' => 'boolean',
        'principal' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}