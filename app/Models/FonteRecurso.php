<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FonteRecurso extends Model
{
    protected $table = 'fontes_recurso';
    protected $primaryKey = 'fonte_recurso_id';

    protected $fillable = [
        'fonte_recurso_orgao_id',
        'fonte_recurso_nome',
        'created_user_id'
    ];

    public $messages = [
        'fonte_recurso_nome.required' => 'O campo "Nome da Fonte de Recurso" é obrigatório.',
        'fonte_recurso_orgao_id.required' => 'O campo "Órgão" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('fonte_recurso_nome', 'like', '%'.$val.'%');
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'fonte_recurso_orgao_id');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
