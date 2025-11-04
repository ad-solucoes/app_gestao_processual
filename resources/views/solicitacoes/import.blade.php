@extends('layouts.app')

@section('title', 'Solicitações - Importar')

@push('styles')
    <style>
    	
    </style>
@endpush

@section('sidebar')
    @parent
@endsection

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('solicitacoes.show', ['solicitacao' => $solicitacao->solicitacao_id, '#itens']) }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Movimentações - Solicitações - Importar ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-upload fa-fw"></i> Importando Itens da Solicitação</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Área de importação de ações de tabela</p>

<div class="text-center">
	<a class="btn btn-secondary btn-principal mb-4" href="{{ route('solicitacoes.download_model_import') }}"><i class="fa fa-download fa-fw"></i> Baixar modelo de arquivos para importação</a>
</div>
		
@if(count($errors) > 0)
<div class="alert alert-danger">
	Erro de validação de upload<br>
	<ul>
		@foreach($errors->all() as $error)
		<li>{{ $error }}</li>
		@endforeach
	</ul>
</div>
@endif

@if($message = Session::get('success'))
<div class="alert alert-success alert-block">
	<button type="button" class="close" data-dismiss="alert">×</button>
	<strong>{{ $message }}</strong>
</div>
@endif

<form method="post" action="{{ route('solicitacoes.import.save', ['solicitacao' => $solicitacao->solicitacao_id]) }}" enctype="multipart/form-data" autocomplete="off">
	{{ csrf_field() }}
	<div class="form-group">
		<table class="table">
			<tr>
				<td width="40%" align="right"><label>Selecione o arquivo para IMPORTAR:</label></td>
				<td width="30">
					<input type="file" name="select_file" />
				</td>
				<td width="30%" align="left">
					<button type="submit" name="upload" class="btn btn-success btn-principal"><i class="fa fa-check fa-fw"></i> Importar Agora</button>
				</td>
			</tr>
			<tr>
				<td colspan="3" align="center"><span class="text-muted">.xls, .xslx</span></td>
			</tr>
		</table>
	</div>
</form>

<br />
<div class="card card-default">
    <h5 class="card-header d-flex justify-content-between align-items-center p-3">
        <div class="titulo-card">
            Listagem dos registros importados:
        </div>
        <div>
        	@if(count($solicitacao->temps) > 0)
        	<button type="button" class="btn btn-danger btn-principal btn-sm" data-toggle="modal" data-target="#modalLimparDados"><i class="fa fa-check fa-fw"></i> Limpar Dados Importados</button> <span class="text-muted">|</span>
        	<button type="button" class="btn btn-primary btn-principal" data-toggle="modal" data-target="#modalTransferir"><i class="fa fa-check fa-fw"></i> Transferir para Base de Dados do Sistema</button>
        	@endif
        </div>
    </h5>

	<div class="card-body">
		@livewire('solicitacoes.temps', ['solicitacao' => $solicitacao])
	</div>
</div>

<!-- Modal Transferir -->
<div class="modal fade" id="modalTransferir" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><i class="fa fa-check fa-fw"></i> Transferir para Base de Dados do Sistema</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="px-2 py-3">
                    <i class="fa fa-exclamation-triangle fa-2x"></i>
                    <h5>Você deseja continuar?</h5>
                </div>
            </div>
            <div class="modal-footer">
                <form action="{{ route('solicitacoes.transferir', ['solicitacao' => $solicitacao->solicitacao_id]) }}" method="post">
                    @csrf

                    <button type="button" class="btn btn-secondary btn-principal" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Não</button> <span>|</span>
                    <button type="submit" class="btn btn-success btn-principal"><i class="fa fa-check fa-fw"></i> Sim</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Transferir -->
<div class="modal fade" id="modalLimparDados" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><i class="fa fa-check fa-fw"></i> Limpar Dados Importados</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="px-2 py-3">
                    <i class="fa fa-exclamation-triangle fa-2x"></i>
                    <h5>Você deseja continuar?</h5>
                </div>
            </div>
            <div class="modal-footer">
                <form action="{{ route('solicitacoes.limpar_importacao', ['solicitacao' => $solicitacao->solicitacao_id]) }}" method="post">
                    @csrf

                    <button type="button" class="btn btn-secondary btn-principal" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Não</button> <span>|</span>
                    <button type="submit" class="btn btn-success btn-principal"><i class="fa fa-check fa-fw"></i> Sim</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script type="text/javascript">
    	$(function(){

    	});
    </script>
@endpush