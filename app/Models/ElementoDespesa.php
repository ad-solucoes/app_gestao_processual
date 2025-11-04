<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ElementoDespesa extends Model
{
    protected $table = 'elementos_despesa';
    protected $primaryKey = 'elemento_despesa_id';

    protected $fillable = [
        'elemento_despesa_codigo',
        'elemento_despesa_nome',
        'created_user_id'
    ];

    public $messages = [
        'elemento_despesa_codigo.required' => 'O campo "Código" é obrigatório.',
        'elemento_despesa_codigo.unique' => 'Este código já está em uso.',
        'elemento_despesa_nome.required' => 'O campo "Nome do Elemento de Despesa" é obrigatório.',
        'elemento_despesa_nome.unique' => 'Este elemento de despesa já está em uso.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('elemento_despesa_nome', 'like', '%'.$val.'%');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
