<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketSuporte extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_ticket',
        'user_id',
        'assunto',
        'descricao',
        'departamento',
        'prioridade',
        'status',
        'admin_id',
        'data_ultima_resposta',
        'data_fechamento'
    ];

    protected $casts = [
        'data_ultima_resposta' => 'date',
        'data_fechamento' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function mensagens()
    {
        return $this->hasMany(TicketMensagem::class, 'ticket_id');
    }
}