@extends('layouts.app')

@section('title', 'Configurações')

@section('sidebar')
@include('layouts.menu')
@endsection

@push('styles')
<style type="text/css">
    
</style>
@endpush

@section('content')
<div class="row area-identificacao">
    <div class="col-6">
        
    </div>
    <div class="col-6 text-right">
        [ Configurações ]
    </div>
</div>

<div class="row">
    <div class="col-3">
        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
            <a class="nav-link @if(request()->tab == 'geral' or request()->tab == '') active @endif" href="{{ route('configuracoes', ['tab' => 'geral']) }}" role="tab" aria-selected="false"><i class="fa fa-caret-right fa-fw"></i> Geral</a>
            <a class="nav-link @if(request()->tab == 'matriculas') active @endif" href="{{ route('configuracoes', ['tab' => 'matriculas']) }}" role="tab" aria-selected="true"><i class="fa fa-caret-right fa-fw"></i> Matrículas</a>
        </div>
    </div>
    <div class="col-9">
        <div class="tab-content" id="v-pills-tabContent">
            <div class="tab-pane fade @if(request()->tab == 'geral' or request()->tab == '') show active @endif" role="tabpanel">
                <h4 class="mb-0 titulo-card-body"><i class="fa fa-cog fa-fw"></i> Configurações Geral</h4>
                <p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

                <form class="mt-5" action="{{ route('configuracoes.save') }}" method="post">
                    @csrf

                    <div class="form-group row">
                        <label for="dia_mes_limite_idade_serie" class="col-sm-4 col-form-label text-right">Dia/Mês <span class="requerido"></span></label>
                        <div class="col-sm-6 input-group-form">
                            <input type="text" name="dia_mes_limite_idade_serie" class="form-control campoDiaMes" value="{{ old('dia_mes_limite_idade_serie', isset($configuracao) ? $configuracao->dia_mes_limite_idade_serie : '') }}" id="dia_mes_limite_idade_serie">
                            <span id="emailHelp" class="form-text text-muted">Limite para faixa de idade dos alunos nas séries relacionadas as escolas da rede pública.</span>
                            @error('dia_mes_limite_idade_serie') <span style="color: red">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group row mt-4">
                        <div class="col-sm-6 offset-sm-3 form-footer text-center">
                            <input type="hidden" name="tab" value="geral">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save fa-fw"></i> Salvar Configurações</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="tab-pane fade @if(request()->tab == 'matriculas') show active @endif" role="tabpanel">
                <h4 class="mb-0 titulo-card-body"><i class="fa fa-cog fa-fw"></i> Configurações Matrículas</h4>
                <p class="mt-0 text-muted subtitulo-card-body">- Campos com * são obrigatórios</p>

                <form class="mt-5" action="{{ route('configuracoes.save') }}" method="post">
                    @csrf

                    <h5 class="mt-5 ml-5 mb-4 font-size-14 titulo-formulario">Datas e Prazos:</h5>

                    <div class="form-group row">
                        <label for="data_inicio_matricula_renovacao" class="col-sm-4 col-form-label text-right">Data Inicial das Matrículas | Renovação <span class="requerido"></span></label>
                        <div class="col-sm-6 input-group-form">
                            <input type="text" name="data_inicio_matricula_renovacao" class="form-control campoData" value="{{ old('data_inicio_matricula_renovacao', isset($configuracao) ? formatoData($configuracao->data_inicio_matricula_renovacao) : '') }}" id="data_inicio_matricula_renovacao">
                            <span id="emailHelp" class="form-text text-muted">Data de início para reserva de vaga e/ou matrículas para as renovações dos alunos vinculados a rede pública.</span>
                            @error('data_inicio_matricula_renovacao') <span style="color: red">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="data_inicio_matricula_novatos" class="col-sm-4 col-form-label text-right">Data Inicial das Matrículas | Novatos <span class="requerido"></span></label>
                        <div class="col-sm-6 input-group-form">
                            <input type="text" name="data_inicio_matricula_novatos" class="form-control campoData" value="{{ old('data_inicio_matricula_novatos', isset($configuracao) ? formatoData($configuracao->data_inicio_matricula_novatos) : '') }}" id="data_inicio_matricula_novatos">
                            <span id="emailHelp" class="form-text text-muted">Data de início para reserva de vaga e/ou matrículas para os novos alunos.</span>
                            @error('data_inicio_matricula_novatos') <span style="color: red">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group row mt-4">
                        <div class="col-sm-6 offset-sm-4 form-footer text-center">
                            <input type="hidden" name="tab" value="matriculas">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save fa-fw"></i> Salvar Configurações</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
