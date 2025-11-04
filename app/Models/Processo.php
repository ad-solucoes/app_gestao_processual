<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Processo extends Model
{
    protected $table = 'processos';
    protected $primaryKey = 'processo_id';

    public $messages = [
        'processo_solicitacao_id.required' => 'O campo "Solicitação" é obrigatório.',
        'processo_data.required' => 'O campo "Data do Processo" é obrigatório.',
        'processo_data_despacho_providencias1.required_if' => 'O campo "Despachar para Providências?" é obrigatório.',
        'processo_data_despacho_providencias2.required_if' => 'O campo "Despachar para Providências?" é obrigatório.',
        'processo_data_despacho_providencias3.required_if' => 'O campo "Despachar para Providências?" é obrigatório.',
        'processo_data_solicitacao_orcamentaria1.required_if' => 'O campo "Solicitar Existência Orçamentária?" é obrigatório.',
        'processo_unidade_orc_id1.required_if' => 'O campo "Unidade Orçamentária" é obrigatório.',
        'processo_projeto_at_id1.required_if' => 'O campo "Projeto Atividade" é obrigatório.',
        'processo_elemento_desp_id1.required_if' => 'O campo "Elemento de Despesa" é obrigatório.',
        'processo_subelemento_desp_id1.required_if' => 'O campo "Subelemento de Despesa" é obrigatório.',
        'processo_programa_id1.required_if' => 'O campo "Programa" é obrigatório.',
        'processo_data_solicitacao_execucao1.required_if' => 'O campo "Data da Solicitação" é obrigatório.',
        'processo_data_solicitacao_execucao2.required_if' => 'O campo "Data da Solicitação" é obrigatório.',
        'processo_data_despacho_execucao1.required_if' => 'O campo "Solicitar Execução?" é obrigatório.',
        'processo_data_despacho_execucao2.required_if' => 'O campo "Solicitar Execução?" é obrigatório.',
        'processo_data_encaminhamento_unidade1.required_if' => 'O campo "Encaminhar para Requisitante?" é obrigatório.',
        'processo_data_encaminhamento_unidade2.required_if' => 'O campo "Encaminhar para Requisitante?" é obrigatório.',
        'processo_data_encaminhamento_contabilidade1.required_if' => 'O campo "Encaminhar a Contabilidade?" é obrigatório.',
        'processo_data_encaminhamento_contabilidade2.required_if' => 'O campo "Encaminhar a Contabilidade?" é obrigatório.',
        'processo_data_encaminhamento_contabilidade3.required_if' => 'O campo "Encaminhar a Contabilidade?" é obrigatório.',
        'processo_tipo_documento_id1.required_if' => 'O campo "Tipo de Documento" é obrigatório.',
        'processo_tipo_documento_id2.required_if' => 'O campo "Tipo de Documento" é obrigatório.',
        'processo_numero_documento_pagamento1.required_if' => 'O campo "Número do Documento" é obrigatório.',
        'processo_numero_documento_pagamento2.required_if' => 'O campo "Número do Documento" é obrigatório.',
        'processo_data_solicitacao_pagamento1.required_if' => 'O campo "Data da Solicitação" é obrigatório.',
        'processo_data_solicitacao_pagamento2.required_if' => 'O campo "Data da Solicitação" é obrigatório.',
        'processo_data_autorizacao_fornecimento_servico2.required_if' => 'O campo "Autorizar Fornecimento/Serviço?" é obrigatório.'
    ];

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('processo_data', 'like', '%'.$val.'%');
    }

    public function solicitacao(){
        return $this->belongsTo(Solicitacao::class, 'processo_solicitacao_id');
    }

    public function tipo_documento(){
        return $this->belongsTo(IipoDocumento::class, 'processo_tipo_documento_id');
    }

    public function unidade_orcamentaria(){
        return $this->belongsTo(UnidadeOrcamentaria::class, 'processo_unidade_orc_id');
    }

    public function projeto_atividade(){
        return $this->belongsTo(ProjetoAtividade::class, 'processo_projeto_at_id');
    }

    public function elemento_despesa(){
        return $this->belongsTo(ElementoDespesa::class, 'processo_elemento_desp_id');
    }

    public function subelemento_despesa(){
        return $this->belongsTo(SubelementoDespesa::class, 'processo_subelemento_desp_id');
    }

    public function programa(){
        return $this->belongsTo(Programa::class, 'processo_programa_id');
    }

    public function status(){
        $status = [
            '1' => 'Tramitando',
            '2' => 'Concluído',
            '3' => 'Cancelado'
        ];

        return $status[$this->processo_status];
    }

    public function usuario_create(){
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function usuario_update(){
        return $this->belongsTo(User::class, 'updated_user_id');
    }
}
