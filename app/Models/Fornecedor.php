<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
    protected $table = 'fornecedores';
    protected $primaryKey = 'fornecedor_id';

    protected $fillable = [
        'fornecedor_nome',
        'fornecedor_tipo_pessoa',
        'fornecedor_documento_cpf',
        'fornecedor_documento_cnpj',
        'fornecedor_endereco',
        'fornecedor_contato',
        'fornecedor_email',
        'fornecedor_status',
        'created_user_id',
        'updated_user_id'
    ];

    public $messages = [
        'fornecedor_nome.required' => 'O campo "Nome do Fornecedor" é obrigatório.',
        'fornecedor_tipo_pessoa.required' => 'O campo "Tipo de Pessoa" é obrigatório.',
        'fornecedor_documento_cpf.required' => 'O campo "CPF nº" é obrigatório.',
        'fornecedor_documento_cpf.cpf' => 'Este número de CPF não é válido.',
        'fornecedor_documento_cpf.unique' => 'Este CPF já está em uso.',
        'fornecedor_documento_cnpj.required' => 'O campo "CNPJ nº" é obrigatório.',
        'fornecedor_documento_cnpj.cnpj' => 'Este número de CNPJ não é válido.',
        'fornecedor_documento_cnpj.unique' => 'Este CNPJ já está em uso.',
        'fornecedor_endereco.required' => 'O campo "Endereço" é obrigatório.',
        'fornecedor_email.email' => 'Este e-mail não é um e-mail válido.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('fornecedor_nome', 'like', '%'.$val.'%');
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
