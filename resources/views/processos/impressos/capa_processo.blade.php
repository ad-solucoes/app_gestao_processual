@extends('layouts.pdf')

@section('title', 'Processos')
@section('document', 'Capa do Processo')

@push('styles')
	<style>
		.quebra{
			display: block;
		}
		.text-border{
			display: block;
			width: 100%;
			border: 2px solid rgba(0, 0, 0, 0.6);
			padding: 5px;
			margin-top: 5px;
			margin-bottom: 25px;
		}
		.font-size-20{
			font-size: 20px;
		}
		.font-size-14{
			font-size: 14px;
		}
		table.table{
			border: 2px solid rgba(0, 0, 0, 0.6);
		}
		table.table tr th{
			font-size: 13px;
			padding: 8px;
			line-height: 15px;
			vertical-align: middle;
		}
		table.table tr td{
			font-size: 12px;
			padding: 6px 8px;
			vertical-align: middle;
			line-height: 12px;
		}
		.area-qrcode{
			position: absolute;
			width: 100%;
			height: 80px;
			top: -20px;
			text-align: right;
		}
		.area-qrcode img{
			width: 80px;
			height: 80px;
			text-align: right;
		}
	</style>
@endpush

@section('content')

<h3 class="text-center">CAPA DE PROCESSO</h3>

<div class="area-qrcode">
    <img src="data:image/png;base64, {!! $qrcode !!}">
</div>

<span class="quebra text-center">PROCESSO NÚMERO:</span>
<span class="font-bold quebra text-center text-border font-size-20">{{ $processo->processo_numero }}</span>

<span class="quebra text-center">UNIDADE REQUISITANTE (INTERESSADO):</span>
<span class="font-bold text-center text-border text-uppercase">{{ $processo->solicitacao->orgao->orgao_nome }}</span>

<span class="quebra text-center">OBJETO:</span>
<span class="font-bold text-center text-border font-size-14">{{ $processo->solicitacao->solicitacao_objeto }}</span>

<table class="table" style="margin-top: 25px">
	<thead>
		<tr>
			<th colspan="3">DISTRIBUIÇÃO DO PROCESSO</th>
		</tr>
		<tr>
			<th width="15%" align="center">DATA</th>
			<th width="45%" align="left">SETOR</th>
			<th align="left">OBSERVAÇÃO</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td align="center">{{ formatoData($processo->processo_data) }}</td>
			<td align="left">SETOR DE INSTRUÇÃO PROCESSUAL</td>
			<td align="left">Abertura do Processo da Solicitação nº. {{ $processo->solicitacao->solicitacao_numero }} de {{ formatoData($processo->solicitacao->solicitacao_data) }}.</td>
		</tr>
		@for($i = 1; $i <= 7;$i++)
		<tr>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
			<td>&nbsp;</td>
		</tr>
		@endfor
	</tbody>
</table>
@endsection