<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubelementoDespesa extends Model
{
    protected $table = 'subelementos_despesa';
    protected $primaryKey = 'subelemento_despesa_id';

    protected $fillable = [
        'subelemento_despesa_codigo',
        'subelemento_despesa_nome',
        'created_user_id'
    ];

    public $messages = [
        'subelemento_despesa_codigo.required' => 'O campo "Código" é obrigatório.',
        'subelemento_despesa_codigo.unique' => 'Este código já está em uso.',
        'subelemento_despesa_nome.required' => 'O campo "Nome do Subelemento de Despesa" é obrigatório.',
        'subelemento_despesa_nome.unique' => 'Este subelemento de despesa já está em uso.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('subelemento_despesa_nome', 'like', '%'.$val.'%');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
