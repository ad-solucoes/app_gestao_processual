<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjetoAtividade extends Model
{
    protected $table = 'projetos_atividade';
    protected $primaryKey = 'projeto_atividade_id';

    protected $fillable = [
        'projeto_atividade_orgao_id',
        'projeto_atividade_codigo',
        'projeto_atividade_nome',
        'created_user_id'
    ];

    public $messages = [
        'projeto_atividade_orgao_id.required' => 'O campo "Órgão" é obrigatório.',
        'projeto_atividade_codigo.required' => 'O campo "Código" é obrigatório.',
        'projeto_atividade_nome.required' => 'O campo "Nome do Projeto/Atividade" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('projeto_atividade_nome', 'like', '%'.$val.'%');
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'projeto_atividade_orgao_id');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
