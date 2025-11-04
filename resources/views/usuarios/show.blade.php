@extends('layouts.app')

@section('title', 'Gerenciamentos - Usuários - Exibir')

@push('styles')
<style type="text/css">

</style>
@endpush

@section('sidebar')
@include('layouts.menu')
@endsection

@section('content')
<div class="row area-identificacao">
	<div class="col-6">
		<a href="{{ route('usuarios.index') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar a Listagem</a>
	</div>
	<div class="col-6 text-right">
		[ Gerenciamentos - Usuários - Exibir ]
	</div>
</div>

<h4 class="mb-0 titulo-card-body"><i class="fa fa-eye fa-fw"></i> Exibir Usuário</h4>
<p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

<ul class="lista-exibir ml-3">
	<li><small>#ID:</small> <span>{{ $usuario->id }}</span></li>
	<li><small>Usuário:</small> <span>{{ $usuario->name }}</span></li>
	<li><small>E-mail:</small> <span>{{ $usuario->email }}</span></li>
	<li><small>Contato:</small> <span>{{ $usuario->contato }}</span></li>
	<li>
		<small>Senha:</small>
		<ul>
			@if($usuario->is_provisional)
			<li>
				<small>Provisória:</small>
				{{ $usuario->password_provisional }}
				<button type="button" class="btn btn-link btn-principal btn-sm" data-toggle="modal" data-target="#modalEnviarEmail"><i class="fa fa-envelope fa-fw"></i> Enviar e-mail para o usuário</button>
			</li>
			@else
			<li><button type="button" class="btn btn-secondary btn-principal btn-sm" data-toggle="modal" data-target="#modalResetar{{ $usuario->id }}"><i class="fa fa-lock fa-fw"></i> Resetar senha provisória</button></li>
			@endif
		</ul>
	</li>
	@if(!$usuario->admin)
		<li><small>Perfil:</small> <span>Unidade Requisitante</span></li>
		<li><small>Órgão:</small> <span>{{ $usuario->orgao->orgao_nome }}</span></li>
	@else
		<li><small>Perfil:</small> <span>Administrador</span></li>
	@endif
	<li><small>Status:</small> 
		<span>
			@if($usuario->status == '1')
			<span class="badge badge-success">Ativo</span>
			@else
			<span class="badge badge-danger">Inativo</span>
			@endif
		</span>
	</li>
	<li>
		<small>Ações:</small> 
		<ul>
			<li>
				@can('Editar Usuario')
				<a href="{{ route('usuarios.edit', ['usuario' => $usuario->id]) }}" class="btn btn-warning btn-principal"><i class="fa fa-pencil-alt fa-fw"></i> Editar Usuário</a> <span>|</span>
				<button type="button" class="btn btn-success btn-principal" data-toggle="modal" data-target="#modalEnviarWhatsapp"><i class="fa fa-paper-plane fa-fw"></i> Enviar pelo Whatsapp</button>
				@endcan
			</li>
		</ul>
	</li>
</ul>

<!-- Modal Enviar E-mail -->
<div class="modal fade" id="modalEnviarEmail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><i class="fa fa-envelope fa-fw"></i> Enviar E-mail para o Usuário</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="px-2 py-3">
                	<h5 class="mb-4">Será enviado um e-mail para <span class="text-info">{{ $usuario->email }}</span>.</h5>
                    <i class="fa fa-exclamation-triangle fa-2x"></i>
                    <h5>Você deseja continuar?</h5>
                </div>
            </div>
            <div class="modal-footer">
                <form action="{{ route('usuarios.enviar_senha', ['usuario' => $usuario->id]) }}" method="post">
                    @csrf

                    <button type="button" class="btn btn-secondary btn-principal" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Não</button>
                    <button type="submit" class="btn btn-success btn-principal"><i class="fa fa-check fa-fw"></i> Sim</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Enviar Whatsapp -->
<div class="modal fade" id="modalEnviarWhatsapp" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
	            <div class="modal-header">
	                <h5 class="modal-title" id="staticBackdropLabel"><i class="fa fa-paper-plane fa-fw"></i> Enviar pelo Whatsapp</h5>
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                    <span aria-hidden="true">&times;</span>
	                </button>
	            </div>
	            <div class="modal-body text-center">
	                <div class="px-2 py-3">
	                	<h5 class="mb-3">Será enviado as informações para o contato
	                		<div class="text-info mt-2">{{ $usuario->contato }}</div>
	                	</h5>
	                    <i class="fa fa-exclamation-triangle fa-2x"></i>
	                    <h5>Você deseja continuar?</h5>
	                </div>
		        </div>
	            <div class="modal-footer">
	            	<form action="{{ route('usuarios.enviar_whatsapp', ['usuario' => $usuario->id]) }}" method="post" target="_blank">
	              		@csrf
	                    <button type="button" class="btn btn-secondary btn-principal" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Não</button>
	                    <button type="submit" class="btn btn-success btn-principal"><i class="fa fa-check fa-fw"></i> Enviar</button>
                    </form>
            	</div>
        	</form>
        </div>
    </div>
</div>

<!-- Modal Resetar -->
<div class="modal fade" id="modalResetar{{ $usuario->id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel"><i class="fa fa-lock fa-fw"></i> Resetar Senha Provisória</h5>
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
                <form action="{{ route('usuarios.resetar', ['usuario' => $usuario->id]) }}" method="post">
                    @csrf

                    <button type="button" class="btn btn-secondary btn-principal" data-dismiss="modal"><i class="fa fa-times fa-fw"></i> Não</button>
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