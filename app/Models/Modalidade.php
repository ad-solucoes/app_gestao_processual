<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modalidade extends Model
{
    protected $table = 'modalidades';
    protected $primaryKey = 'modalidade_id';

    protected $fillable = [
        'modalidade_nome',
        'created_user_id'
    ];

    public $messages = [
        'modalidade_nome.required' => 'O campo "Nome da Modalidade" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('modalidade_nome', 'like', '%'.$val.'%');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
