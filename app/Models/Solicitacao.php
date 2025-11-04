<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitacao extends Model
{
    protected $table = 'solicitacoes';
    protected $primaryKey = 'solicitacao_id';

    public $messages = [
        'solicitacao_assunto.required' => 'O campo "Assunto" é obrigatório.',
        'solicitacao_fornecedor_id.required' => 'O campo "Fornecedor" é obrigatório.',
        'solicitacao_tipo_documento_id.required' => 'O campo "Tipo do Documento" é obrigatório.',
        'solicitacao_numero_documento_pagamento.required' => 'O campo "Número do Documento" é obrigatório.',
        'solicitacao_valor_pagamento.required' => 'O campo "Valor do Pagamento" é obrigatório.',
        'solicitacao_observacao_pagamento.required' => 'O campo "Observação para Pagamento" é obrigatório.',
        'solicitacao_objeto.required' => 'O campo "Objeto Solicitado" é obrigatório.',
        'solicitacao_justificativa.required' => 'O campo "Justificativa" é obrigatório.',
        'solicitacao_local_entrega.required' => 'O campo "Local da Entrega" é obrigatório.',
        'solicitacao_demais_informacoes.required' => 'O campo "Demais Informações" é obrigatório.',
        'solicitacao_licitado.required_unless' => 'O campo "Licitado?" é obrigatório.',
        'solicitacao_licitacao_id.required_if' => 'O campo "Licitação" é obrigatório.',
        'solicitacao_orgao_id.required' => 'O campo "Órgão" é obrigatório.',
        'solicitacao_fonte_recurso_id.required' => 'O campo "Fonte de Recurso" é obrigatório.',
        'solicitacao_tipo.required' => 'O campo "Tipo de Solicitação" é obrigatório.',
        'solicitacao_data.required' => 'O campo "Data da Solicitação" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('solicitacao_data', 'like', '%'.$val.'%');
    }

    public function orgao(){
        return $this->belongsTo(Orgao::class, 'solicitacao_orgao_id');
    }

    public function fornecedor(){
        return $this->belongsTo(Fornecedor::class, 'solicitacao_fornecedor_id');
    }

    public function licitacao(){
        return $this->belongsTo(Licitacao::class, 'solicitacao_licitacao_id');
    }

    public function tipo_documento(){
        return $this->belongsTo(TipoDocumento::class, 'solicitacao_tipo_documento_id');
    }

    public function fonte_recurso(){
        return $this->belongsTo(FonteRecurso::class, 'solicitacao_fonte_recurso_id');
    }

    public function itens(){
        return $this->hasMany(SolicitacaoItem::class, 'si_solicitacao_id');
    }

    public function processo(){
        return $this->hasOne(Processo::class, 'processo_solicitacao_id');
    }

    public function temps(){
        return $this->hasMany(SolicitacaoItemTemp::class, 'si_solicitacao_id');
    }

    public function status(){
        $status = [
            '1' => 'Pendente',
            '2' => 'Andamento',
            '3' => 'Processado',
            '4' => 'Encerrado',
            '5' => 'Cancelado'
        ];

        return $status[$this->solicitacao_status];
    }

    public function atualiza_status(){
        if($this->processo){
            if($this->processo->processo_status == '1'){
                $this->solicitacao_status = '3';
                $this->save();
            }elseif($this->processo->processo_status == '2'){
                $this->solicitacao_status = '4';
                $this->save();
            }elseif($this->processo->processo_status == '2'){
                $this->solicitacao_status = '5';
                $this->save();
            }
        }elseif(count($this->itens) > 0){
            $this->solicitacao_status = '2';
            $this->save();
        }else{
            $this->solicitacao_status = '1';
            $this->save();
        }
    }

    public function valor_total(){
        $registros = SolicitacaoItem::where('si_solicitacao_id', $this->solicitacao_id)->get();

        $total = 0;
        foreach ($registros as $key => $value) {
            $total += $value->si_quantidade * $value->si_valor_unitario;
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
