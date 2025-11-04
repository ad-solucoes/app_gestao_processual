<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnidadeOrcamentaria extends Model
{
    protected $table = 'unidades_orcamentaria';
    protected $primaryKey = 'unidade_orcamentaria_id';

    protected $fillable = [
        'unidade_orcamentaria_orgao_id',
        'unidade_orcamentaria_codigo',
        'unidade_orcamentaria_nome',
        'created_user_id'
    ];

    public $messages = [
        'unidade_orcamentaria_orgao_id.required' => 'O campo "Órgão" é obrigatório.',
        'unidade_orcamentaria_codigo.required' => 'O campo "Código" é obrigatório.',
        'unidade_orcamentaria_nome.required' => 'O campo "Nome da Unidade Orçamentária" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('unidade_orcamentaria_nome', 'like', '%'.$val.'%');
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'unidade_orcamentaria_orgao_id');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
