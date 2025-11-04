<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnderecoEntrega extends Model
{
    protected $table = 'enderecos_entrega';
    protected $primaryKey = 'endereco_entrega_id';

    protected $fillable = [
        'endereco_entrega_orgao_id',
        'endereco_entrega_nome'
    ];

    public $messages = [
        'endereco_entrega_nome.required' => 'O campo "Endereço de Entrega" é obrigatório.',
        'endereco_entrega_orgao_id.required' => 'O campo "Órgão" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('endereco_entrega_nome', 'like', '%'.$val.'%');
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'endereco_entrega_orgao_id');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
