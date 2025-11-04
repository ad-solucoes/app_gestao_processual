<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licitacao extends Model
{
    protected $table = 'licitacoes';
    protected $primaryKey = 'licitacao_id';

    public $messages = [
        'licitacao_fornecedor_id.required' => 'O campo "Fornecedor" é obrigatório.',
        'licitacao_modalidade_id.required' => 'O campo "Modalidade" é obrigatório.',
        'licitacao_contrato_upload.mimes' => 'O arquivo deve ser no formato PDF.',
        'licitacao_contrato_upload.max' => 'O arquivo deve ter no máximo 10MB.',
        'licitacao_numero.required' => 'O campo "Número" é obrigatório.',
        'licitacao_representante_cpf.cpf' => 'Este CPF não é um número válido.',
        'licitacao_data_inicio.required' => 'O campo "Data Início" é obrigatório.',
        'licitacao_data_inicio.date_format' => 'A data início não corresponde ao formato d/m/Y.',
        'licitacao_data_termino.required' => 'O campo "Data Término" é obrigatório.',
        'licitacao_data_termino.date_format' => 'A data término não corresponde ao formato d/m/Y.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('licitacao_data_inicio', 'like', '%'.$val.'%');
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'licitacao_orgao_id');
    }

    public function fornecedor(){
        return $this->belongsTo(Fornecedor::class, 'licitacao_fornecedor_id');
    }

    public function modalidade(){
        return $this->belongsTo(Modalidade::class, 'licitacao_modalidade_id');
    }

    public function itens(){
        return $this->hasMany(LicitacaoItem::class, 'li_licitacao_id');
    }

    public function temps(){
        return $this->hasMany(LicitacaoItemTemp::class, 'li_licitacao_id');
    }

    public function valor_total_itens(){
        $registros = LicitacaoItem::where('li_licitacao_id', $this->licitacao_id)->get();

        $total = 0;
        foreach ($registros as $key => $value) {
            $total += $value->li_quantidade * $value->li_valor_unitario;
        }

        return $total;
    }

    public function valor_total_temps(){
        $registros = LicitacaoItemTemp::where('li_licitacao_id', $this->licitacao_id)->get();

        $total = 0;
        foreach ($registros as $key => $value) {
            $total += $value->li_quantidade * $value->li_valor_unitario;
        }

        return $total;
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
