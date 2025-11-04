@extends('layouts.app')

@section('title', 'Mudar Senha')

@section('sidebar')
@include('layouts.menu')
@endsection

@section('content')
<div class="row area-identificacao">
    <div class="col-6">
        <a href="{{ route('home') }}"><i class="fa fa-long-arrow-alt-left fa-fw"></i> Voltar ao Dashboard</a>
    </div>
    <div class="col-6 text-right">
        [ Mudar Senha Provisória ]
    </div>
</div>

<form action="{{route('senha_save')}}" method="post" autocomplete="off">
    @csrf
    <h4 class="mb-0 titulo-card-body"><i class="fas fa-lock fa-fw"></i> Mudando a Senha Provisória</h4>
    <p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

    <div class="text-center mt-4 text-danger w-50 mx-auto">
        <h5>Para acessar as demais áreas do sistema, você precisa alterar sua senha, pois a mesma é PROVISÓRIA!</h5>
    </div>

    <div class="mt-4 form-group row">
        <label for="nova_senha" class="col-sm-3 col-form-label text-right">Nova Senha <span class="requerido"></span></label>
        <div class="col-sm-6 input-group-form">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-lock fa-fw"></i></span>
                </div>
                <input type="password" name="nova_senha" class="form-control" id="nova_senha" value="{{old('nova_senha')}}">
            </div>
            <span id="emailHelp" class="form-text text-muted">Digite uma senha de 5 a 8 caracteres.</span>
            @error('nova_senha') <span style="color: red">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="repetir_senha" class="col-sm-3 col-form-label text-right">Repetir Senha <span class="requerido"></span></label>
        <div class="col-sm-6 input-group-form">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-lock fa-fw"></i></span>
                </div>
                <input type="password" name="repetir_senha" class="form-control" id="repetir_senha" value="{{old('repetir_senha')}}">
            </div>
            <span id="emailHelp" class="form-text text-muted">Repetir a senha informada no campo 'Nova Senha'.</span>
            @error('repetir_senha') <span style="color: red">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="senha_atual" class="col-sm-3 col-form-label text-right">Senha Atual (provisória) <span class="requerido"></span></label>
        <div class="col-sm-6 input-group-form">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-lock fa-fw"></i></span>
                </div>
                <input type="password" name="senha_atual" class="form-control" id="senha_atual" value="{{old('senha_atual')}}">
            </div>
            <span id="emailHelp" class="form-text text-muted">Digite sua senha atual (Provisória).</span>
            @error('senha_atual') <span style="color: red">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="form-group row mt-4">
        <div class="col-sm-6 offset-sm-3 form-footer text-center">
            @can('Salvar Mudar Senha')
            <button type="submit" class="btn btn-primary"><i class="fa fa-check fa-fw"></i> Mudar Senha Provisória</button>
            @endcan
        </div>
    </div>
</form>
@endsection
