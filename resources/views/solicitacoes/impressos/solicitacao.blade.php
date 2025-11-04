@extends('layouts.pdf')

@section('title', 'Solicitação')
@section('document', 'Impressão')

@push('styles')
	<style>
		.titulo-form{
			font-weight: bold;
			text-align: center;
			font-size: 16px;
		}
		.titulo-form small{
			font-weight: normal;
			text-align: center;
			font-size: 12px;
		}
		.font-sublinhado{
			margin-left: 5px;
			margin-right: 3px;
			font-weight: bold;
		}
		.destaque{
			background-color: rgba(0, 0, 0, .1);
			padding: 1px 5px 3px 5px;
			font-weight: bold;
			font-size: 12px;
		}
		.text-justificado{
			text-align: justify;
		}
		.texto-reduzido{
			padding: 10px 20px;
		}
		table.table tr th{
			font-size: 10px;
		}
		table.table tr td{
			font-size: 11.5px;
			padding: 2px 5px;
		}
		.mb-15{
			margin-bottom: 15px;
		}
		.mb-25{
			margin-bottom: 25px;
		}
		.recuo { text-indent:4em }
		.texto-uppercase{
			text-transform: uppercase;
		}
	</style>
@endpush

@section('content')
<span class="texto-paragrafo">Ofício nº {{ $solicitacao->solicitacao_numero_oficio ?? '_______' }}/{{ date('Y', strtotime($solicitacao->solicitacao_data)) }} - {{ $solicitacao->orgao->orgao_sigla }}</span>
<span class="texto-paragrafo text-right mb-15">Barra de Santo Antônio/AL, Em {{ dataExtenso($solicitacao->solicitacao_data) }}.</span>

<span class="texto-paragrafo">À Senhora Excelência</span>
<span class="texto-paragrafo font-bold">LÍVIA CARLA DA SILVA ALVES</span>
<span class="texto-paragrafo">Prefeita</span>
<span class="texto-paragrafo mb-25">Barra de Santo Antônio/AL</span>

<span class="texto-paragrafo text-justificado mb-15">Assunto: <span class="font-bold texto-uppercase">{{ $solicitacao->solicitacao_assunto }}.</span></span>

<span class="texto-paragrafo recuo mb-25" style="margin-top: 45px">Sra. Prefeita,</span>

<?php
if($solicitacao->solicitacao_tipo == '1'){
	$tipo = 'aquisição';
}elseif($solicitacao->solicitacao_tipo == '2'){
	$tipo = 'contratação';
}elseif($solicitacao->solicitacao_tipo == '3'){
	$tipo = 'convênio';
}

if($solicitacao->solicitacao_licitacao_id){
	if($solicitacao->licitacao->licitacao_ata_numero_ano !== null){
		$licitacao = $solicitacao->licitacao->modalidade->modalidade_nome.' nº. '.$solicitacao->licitacao->licitacao_numero.' constantes na Ata de Registro de Preço (ARP) nº '.$solicitacao->licitacao->licitacao_ata_numero_ano;
	}else{
		$licitacao = $solicitacao->licitacao->modalidade->modalidade_nome.' nº. '.$solicitacao->licitacao->licitacao_numero;
	}	
}else{
	$licitacao = '';
}
?>

@if($solicitacao->solicitacao_tipo == '3')

<?php
if($solicitacao->solicitacao_tipo_documento_pagamento == '1'){
    $tipo_documento_pagamento = 'Nota Fiscal';
}elseif($solicitacao->solicitacao_tipo_documento_pagamento == '2'){
    $tipo_documento_pagamento = 'Nota Fiscal de Serviço';
}elseif($solicitacao->solicitacao_tipo_documento_pagamento == '3'){
    $tipo_documento_pagamento = 'Fatura de competência '.$solicitacao->solicitacao_numero_documento_pagamento;
}elseif($solicitacao->solicitacao_tipo_documento_pagamento == '4'){
    $tipo_documento_pagamento = 'Folha de Pagamento';
}
?>
	@if($solicitacao->solicitacao_licitado == 1)
	<span class="texto-paragrafo text-justificado recuo mb-15">Vimos através do presente, solicitar de Vossa Excelência, pagamento da {{ $tipo_documento_pagamento }}, em favor da empresa <span class="font-bold">{{ $solicitacao->fornecedor->fornecedor_nome }}</span>, sob o {{ $solicitacao->fornecedor->fornecedor_tipo_pessoa == 'fisica' ? 'CPF' : 'CNPJ' }} nº. <span class="font-bold">{{ $solicitacao->fornecedor->fornecedor_tipo_pessoa == 'fisica' ? $solicitacao->fornecedor->fornecedor_documento_cpf : $solicitacao->fornecedor->fornecedor_documento_cnpj }}</span>, no valor total de R$ <span class="font-bold">{{ formatoValor($solicitacao->solicitacao_valor_pagamento) }} ({{ valorExtenso($solicitacao->solicitacao_valor_pagamento) }}).</span></span>
	@else
	<span class="texto-paragrafo text-justificado recuo mb-15">Vimos através do presente, solicitar de Vossa Excelência, pagamento da {{ $solicitacao->tipo_documento->tipo_documento_nome }}, com o número {{ $solicitacao->solicitacao_numero_documento_pagamento }} no valor total de R$ <span class="font-bold">{{ formatoValor($solicitacao->solicitacao_valor_pagamento) }} ({{ valorExtenso($solicitacao->solicitacao_valor_pagamento) }})</span>, em favor de <span class="font-bold">{{ $solicitacao->fornecedor->fornecedor_nome }}</span>, sob o {{ $solicitacao->fornecedor->fornecedor_tipo_pessoa == 'fisica' ? 'CPF' : 'CNPJ' }} nº. <span class="font-bold">{{ $solicitacao->fornecedor->fornecedor_tipo_pessoa == 'fisica' ? $solicitacao->fornecedor->fornecedor_documento_cpf : $solicitacao->fornecedor->fornecedor_documento_cnpj }}</span>.</span></span>
	@endif
@else
	@if($solicitacao->solicitacao_licitado == 1)
	<span class="text-justificado texto-paragrafo recuo mb-15"><span>Vimos através do presente, solicitar de Vossa Excelência, a {{ $tipo }} de <span class="font-sublinhado">{{ $solicitacao->solicitacao_objeto }}</span>, fornecidos pela empresa <span class="font-bold">{{ $solicitacao->fornecedor->fornecedor_nome }}</span>, sob o {{ $solicitacao->fornecedor->fornecedor_tipo_pessoa == 'fisica' ? 'CPF' : 'CNPJ' }} nº. <span class="font-bold">{{ $solicitacao->fornecedor->fornecedor_tipo_pessoa == 'fisica' ? $solicitacao->fornecedor->fornecedor_documento_cpf : $solicitacao->fornecedor->fornecedor_documento_cnpj }}</span>, fundamentada no <span class="font-bold">{{ $licitacao }}</span>.</span></span>
	@else
	<span class="texto-paragrafo text-justificado recuo mb-15">Vimos através do presente, solicitar de Vossa Excelência, a {{ $tipo }} de <span class="font-sublinhado">{{ $solicitacao->solicitacao_objeto }}.</span></span>
	@endif
@endif

@if($solicitacao->solicitacao_fonte_recurso_id != '')
<span class="texto-paragrafo text-justificado recuo mb-15">Fonte de Recurso: <span class="font-bold">{{ $solicitacao->fonte_recurso->fonte_recurso_nome }}.</span></span>
@endif

<span class="texto-paragrafo text-justificado recuo mb-15"><span>Sem mais para o momento, aproveitamos a oportunidade para apresentarmos protestos de estima e consideração.</span></span>

<span class="texto-paragrafo recuo mb-15">Atenciosamente,</span>

<span class="texto-paragrafo text-center font-bold" style="margin-top: 125px;">{{ $solicitacao->orgao->orgao_gestor_nome }}</span>
<span class="texto-paragrafo text-center">- {{ $solicitacao->orgao->orgao_funcao }} -</span>
<small class="texto-paragrafo text-center">@if($solicitacao->orgao->orgao_portaria_numero != '')[ Portaria nº {{ $solicitacao->orgao->orgao_portaria_numero }} ]@endif</small>

@if($solicitacao->solicitacao_tipo != '3')
<div style="page-break-after: always;"></div>

<span class="texto-paragrafo mb-15 titulo-form" style="margin: 25px;margin-top: 0px">TERMO DE REFERÊNCIA DA SOLICITAÇÃO<br/><small>SOLICITAÇÃO nº <b>{{ $solicitacao->solicitacao_numero }}</b> | DATA: <b>{{ formatoData($solicitacao->solicitacao_data) }}</b></small></span>

<span class="texto-paragrafo destaque">1. OBJETO SOLICITADO</span>
<span class="texto-paragrafo texto-reduzido mb-15">{{ $solicitacao->solicitacao_objeto }}.</span>

	@if($solicitacao->solicitacao_licitado == 1)
	<table class="table mb-15">
		<thead>
			<tr>
				<th width="50" rowspan="2">ITEM</th>
				<th align="left" rowspan="2">DESCRIÇÃO DO OBJETO</th>
				<th width="60" rowspan="2">QTDE</th>
				<th colspan="2">VALOR (R$)</th>
			</tr>
			<tr>
				<th width="70" align="right">UNITÁRIO</th>
				<th width="70" align="right">TOTAL</th>
			</tr>
		</thead>
		<tbody>
			<?php
			$total_geral = 0;
			
			$itens = \App\Models\SolicitacaoItem::where('si_solicitacao_id', $solicitacao->solicitacao_id)->orderBy('si_item')->get();
			?>
			@forelse($itens as $item)
			<tr>
				<td align="center">{{ $item->si_item }}</td>
				<td>
					{{ $item->si_objeto }}
					@if($item->si_unidade != '')
                    | Unidade: {{ $item->si_unidade }}
                    @endif
                    @if($item->si_marca != '')
                    | Marca: {{ $item->si_marca }}
                    @endif
                    @if($item->si_modelo != '')
                    | Modelo: {{ $item->si_modelo }}
                    @endif
				</td>
				<td align="center">{{ $item->si_quantidade }}</td>
				<td align="right">{{ formatoValor($item->si_valor_unitario) }}</td>
				<td align="right">{{ formatoValor($item->si_quantidade * $item->si_valor_unitario) }}</td>
			</tr>

			<?php
			$total_geral += $item->si_quantidade * $item->si_valor_unitario;
			?>
			@empty
			<tr>
				<td align="center" colspan="5">Nenhum item relacionados à esta solicitação...</td>
			</tr>
			@endforelse
		</tbody>
		<tfoot>
			<tr>
				<th colspan="4" align="right">TOTAL GERAL</th>
				<th align="right">{{ formatoValor($total_geral) }}</th>
			</tr>
		</tfoot>
	</table>
	@else
	<table class="table mb-15">
		<thead>
			<tr>
				<th width="50" align="center">ITEM</th>
				<th align="left">DESCRIÇÃO DO OBJETO</th>
				<th width="60" align="center">QTDE</th>
			</tr>
		</thead>
		<tbody>
			@forelse($solicitacao->itens as $item)
			<tr>
				<td align="center">{{ $item->si_item }}</td>
				<td>
					{{ $item->si_objeto }}
					@if($item->si_unidade != '')
                    | Unidade: {{ $item->si_unidade }}
                    @endif
                    @if($item->si_marca != '')
                    | Marca: {{ $item->si_marca }}
                    @endif
                    @if($item->si_modelo != '')
                    | Modelo: {{ $item->si_modelo }}
                    @endif
				</td>
				<td align="center">{{ $item->si_quantidade }}</td>
			</tr>
			@empty
			<tr>
				<td align="center" colspan="3">Nenhum item relacionados à esta solicitação...</td>
			</tr>
			@endforelse
		</tbody>
	</table>
	@endif

<span class="texto-paragrafo destaque">2. JUSTIFICATIVA</span>
<span class="texto-paragrafo texto-reduzido mb-15">{{ $solicitacao->solicitacao_justificativa }}.</span>

<span class="texto-paragrafo destaque">3. LOCAL DE ENTREGA</span>
<span class="texto-paragrafo texto-reduzido mb-15">{{ $solicitacao->solicitacao_local_entrega }}.</span>

<span class="texto-paragrafo destaque">4. DEMAIS INFORMAÇÕES:</span>
<span class="texto-paragrafo texto-reduzido">{{ $solicitacao->solicitacao_demais_informacoes }}.</span>
@endif

@endsection