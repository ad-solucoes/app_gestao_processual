<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    protected $table = 'programas';
    protected $primaryKey = 'programa_id';

    protected $fillable = [
        'programa_orgao_id',
        'programa_codigo',
        'programa_nome',
        'created_user_id'
    ];

    public $messages = [
        'programa_orgao_id.required' => 'O campo "Órgão" é obrigatório.',
        'programa_nome.required' => 'O campo "Nome do Programa" é obrigatório.',
        'programa_codigo.required' => 'O campo "Código" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('programa_nome', 'like', '%'.$val.'%');
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'programa_orgao_id');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
