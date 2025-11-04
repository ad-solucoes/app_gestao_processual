<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orgao extends Model
{
    protected $table = 'orgaos';
    protected $primaryKey = 'orgao_id';

    protected $fillable = [
        'orgao_nome',
        'orgao_sigla',
        'orgao_endereco',
        'orgao_requisitante',
        'orgao_gestor_nome',
        'orgao_funcao',
        'orgao_portaria_numero',
        'orgao_logo',
        'orgao_status',
    ];

    public $messages = [
        'orgao_nome.required' => 'O campo "Nome do Órgão" é obrigatório.',
        'orgao_nome.unique' => 'Este órgão já está em uso.',
        'orgao_sigla.required' => 'O campo "Sigla" é obrigatório.',
        'orgao_sigla.unique' => 'Esta sigla já está em uso.',
        'orgao_endereco.required' => 'O campo "Endereço" é obrigatório.',
        'orgao_requisitante.required' => 'O campo "Unidade Requisitante?" é obrigatório.',
        'orgao_gestor_nome.required_if' => 'O campo "Nome do Gestor" é obrigatório.',
        'orgao_funcao.required_if' => 'O campo "Função do Gestor" é obrigatório.',
        'orgao_portaria_numero.required_if' => 'O campo "Nº da Portaria" é obrigatório.',
        'orgao_logo.required' => 'O campo "Logo" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('orgao_nome', 'like', '%'.$val.'%');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
