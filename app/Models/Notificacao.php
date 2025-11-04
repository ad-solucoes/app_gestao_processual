<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacao extends Model
{
    protected $table = 'notifications';
    protected $keyType = 'string';

    protected $fillable = [
        'type',
        'notifiable_type',
        'notifiable_id',
        'data',
        'read_at'
    ];

    public $messages = [
        'elemento_despesa_nome.required' => 'O campo "Nome de Agrupamento de Assunto" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('id', 'like', '%'.$val.'%');
    }
}
