<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assunto extends Model
{
    protected $table = 'assuntos';
    protected $primaryKey = 'assunto_id';

    protected $fillable = [
        'assunto_agrupamento_id',
        'assunto_orgao_id',
        'assunto_nome',
        'created_user_id'
    ];

    public $messages = [
        'assunto_nome.required' => 'O campo "Assunto" é obrigatório.',
        'assunto_agrupamento_id.required' => 'O campo "Agrupamento" é obrigatório.',
        'assunto_orgao_id.required' => 'O campo "Órgão" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('assunto_nome', 'like', '%'.$val.'%');
    }

    public function agrupamento_assunto(){
        return $this->belongsTo(AgrupamentoAssunto::class, 'assunto_agrupamento_id');
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'assunto_orgao_id');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
