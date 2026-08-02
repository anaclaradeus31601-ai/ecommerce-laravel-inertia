<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAtividade extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'acao',
        'detalhes',
        'ip_adress',
        'user_agent'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}