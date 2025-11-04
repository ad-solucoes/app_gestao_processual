<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgrupamentoAssunto extends Model
{
    protected $table = 'agrupamentos_assunto';
    protected $primaryKey = 'agrupamento_assunto_id';

    protected $fillable = [
        'agrupamento_assunto_orgao_id',
        'agrupamento_assunto_nome',
        'created_user_id'
    ];

    public $messages = [
        'agrupamento_assunto_nome.required' => 'O campo "Nome de Agrupamento de Assunto" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('agrupamento_assunto_nome', 'like', '%'.$val.'%');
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
