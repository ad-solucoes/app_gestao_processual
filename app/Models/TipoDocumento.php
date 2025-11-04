<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    protected $table = 'tipos_documento';
    protected $primaryKey = 'tipo_documento_id';

    protected $fillable = [
        'tipo_documento_nome',
        'created_user_id'
    ];

    public $messages = [
        'tipo_documento_nome.required' => 'O campo "Nome do Tipo de Documento" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('tipo_documento_nome', 'like', '%'.$val.'%');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
