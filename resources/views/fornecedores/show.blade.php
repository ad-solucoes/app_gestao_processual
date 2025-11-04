@extends('layouts.app')

@section('title', 'Fornecedores - Exibir')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('fornecedores.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Fornecedores - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibindo Fornecedor</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre o registro selecionado</p>

<ul class="lista-exibir ml-3">
	<li><small>ID: </small><b>{{ formatoId($fornecedor->fornecedor_id, 2) }}</b></li>
	<li><small>Nome do Fornecedor: </small><b>{{ $fornecedor->fornecedor_nome }}</b></li>
	<li>
		<small>Tipo de Pessoa:</small>
		@if($fornecedor->fornecedor_tipo_pessoa == 1)
		<b>Física</b>
		@else
		<b>Jurídica</b>
		@endif
	</li>
	<li>
		@if($fornecedor->fornecedor_tipo_pessoa == 'fisica')
		<small>CPF nº:</small>
		<b>{{ $fornecedor->fornecedor_documento_cpf }}</b>
		@else
		<small>CNPJ nº:</small>
		<b>{{ $fornecedor->fornecedor_documento_cnpj }}</b>
		@endif
	</li>
	<li><small>Endereço: </small><b>{{ $fornecedor->fornecedor_endereco }}</b></li>
	<li><small>Contato: </small><b>{{ $fornecedor->fornecedor_contato }}</b></li>
	<li><small>E-mail: </small><b>{{ $fornecedor->fornecedor_email }}</b></li>
	<li>
		<small>Status:</small>
		@if($fornecedor->fornecedor_status == 1)
		<span class="badge badge-success">Ativo</span>
		@else
		<span class="badge badge-danger">Inativo</span>
		@endif
	</li>

	<li>
		<small>Ações:</small> 
		<ul>
			<li>
				@can('Editar Fornecedor')
				<a href="{{ route('fornecedores.edit', ['fornecedor' => $fornecedor->fornecedor_id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Fornecedor</a>
				@else
				<a href="#" class="btn btn-warning btn-principal disabled" disabled><i class="fa fa-pencil-alt fa-fw"></i> Editar Fornecedor</a>
				@endif
			</li>
		</ul>
	</li>
</ul>

@if(auth()->user()->admin)
<div class="linha-divisor"></div>
	@if(!empty($fornecedor->usuario_create) or !empty($fornecedor->usuario_update))
	<h5 class="mb-0 mt-5 titulo-card-body"><i class="fa fa-angle-double-right fa-fw"></i> Informações do registro</h5>
	<p class="mt-0 text-muted subtitulo-card-body">- Informações sobre criação e edição do registro</p>

	<ul class="lista-exibir ml-3">
		@if(!empty($fornecedor->usuario_create))
			<li><small>Criado por:</small> <span>{{$fornecedor->usuario_create->name}} <small>, em {{formatoDataHoraCompleta($fornecedor->created_at)}}</small></span></li>
		@endif
		@if(!empty($fornecedor->usuario_update))
			<li><small>Editado por:</small> <span>{{$fornecedor->usuario_update->name}} <small>, em {{formatoDataHoraCompleta($fornecedor->updated_at)}}</small></span></li>
		@endif
	</ul>
	@endif
@endif
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){

    	});
    </script>
@endpush