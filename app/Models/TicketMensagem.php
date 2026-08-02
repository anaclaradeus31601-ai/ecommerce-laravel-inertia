<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketMensagem extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'mensagem',
        'anexo_url',
        'tipo'
    ];

    public function ticket()
    {
        return $this->belongsTo(TicketSuporte::class, 'ticket_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}