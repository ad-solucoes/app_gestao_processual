@inject('resources', 'App\Services\ResourcesService')
<div class="sidebar-sticky pt-3 pb-4">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{(request()->is('home'))? 'active': ''}}" href="{{ route('home') }}">
                <i class="fa fa-tachometer-alt fa-fw"></i>
                Dashboard
            </a>
        </li>
    </ul>

    @canany(['Listar Fonte de Recurso', 'Listar Endereco de Entrega', 'Listar Tipo de Documento', 'Listar Modalidade', 'Listar Orgao', 'Listar Unidade Orcamentaria', 'Listar Projeto Atividade', 'Listar Elemento de Despesa', 'Listar Subelemento de Despesa', 'Listar Programa', 'Listar Agrupamento de Assunto', 'Listar Assunto'])
    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted font-weight-bold">
        <span><i class="fa fa-plus fa-fw"></i> Cadastros</span>
    </h6>
    <ul class="nav flex-column mb-2 ml-3">
        @can('Listar Orgao')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/orgaos*'))? 'active': ''}}" href="{{ route('orgaos.index') }}">
                Orgãos
            </a>
        </li>
        @endcan
        @can('Listar Unidade Orcamentaria')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/unidades_orcamentaria*'))? 'active': ''}}" href="{{ route('unidades_orcamentaria.index') }}">
                Unidades Orçamentária
            </a>
        </li>
        @endcan
        @can('Listar Projeto Atividade')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/projetos_atividade*'))? 'active': ''}}" href="{{ route('projetos_atividade.index') }}">
                Projetos/Atividades
            </a>
        </li>
        @endcan
        @can('Listar Programa')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/programas*'))? 'active': ''}}" href="{{ route('programas.index') }}">
                Programas
            </a>
        </li>
        @endcan
        @can('Listar Fonte de Recurso')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/fontes_recurso*'))? 'active': ''}}" href="{{ route('fontes_recurso.index') }}">
                Fontes de Recurso
            </a>
        </li>
        @endcan
        @can('Listar Elemento de Despesa')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/elementos_despesa*'))? 'active': ''}}" href="{{ route('elementos_despesa.index') }}">
                Elementos de Despesa
            </a>
        </li>
        @endcan
        @can('Listar Subelemento de Despesa')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/subelementos_despesa*'))? 'active': ''}}" href="{{ route('subelementos_despesa.index') }}">
                Subelementos de Despesa
            </a>
        </li>
        @endcan
        @can('Listar Endereco de Entrega')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/enderecos_entrega*'))? 'active': ''}}" href="{{ route('enderecos_entrega.index') }}">
                Endereços de Entrega
            </a>
        </li>
        @endcan
        @can('Listar Tipo de Documento')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/tipos_documento*'))? 'active': ''}}" href="{{ route('tipos_documento.index') }}">
                Tipos de Documento
            </a>
        </li>
        @endcan
        @can('Listar Modalidade')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/modalidades*'))? 'active': ''}}" href="{{ route('modalidades.index') }}">
                Modalidades
            </a>
        </li>
        @endcan
        @can('Listar Agrupamento de Assunto')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/agrupamentos_assunto*'))? 'active': ''}}" href="{{ route('agrupamentos_assunto.index') }}">
                Agrupamentos Assunto
            </a>
        </li>
        @endcan
        @can('Listar Assunto')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('cadastros/assuntos*'))? 'active': ''}}" href="{{ route('assuntos.index') }}">
                Assuntos
            </a>
        </li>
        @endcan
    </ul>
    @endcan

    @canany(['Listar Notificacao', 'Listar Permissao', 'Listar Perfil', 'Listar Usuario'])
    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted font-weight-bold">
        <span><i class="fa fa-users fa-fw"></i> Gerenciamentos</span>
    </h6>
    <ul class="nav flex-column mb-2 ml-3">
        @can('Listar Notificacao')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('gerenciamentos/notificacoes*'))? 'active': ''}}" href="{{ route('notificacoes.index') }}">
                Notificações @if($resources and $resources->notificacoes_nao_lida() > 0) &nbsp;<span class="badge badge-danger">{{ $resources->notificacoes_nao_lida() }}</span>@endif
            </a>
        </li>
        @endcan
        @can('Listar Permissao')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('gerenciamentos/permissoes*'))? 'active': ''}}" href="{{ route('permissoes.index') }}">
                Permissões
            </a>
        </li>
        @endcan
        @can('Listar Perfil')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('gerenciamentos/perfis*'))? 'active': ''}}" href="{{ route('perfis.index') }}">
                Perfis
            </a>
        </li>
        @endcan
        @can('Listar Usuario')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('gerenciamentos/usuarios*'))? 'active': ''}}" href="{{ route('usuarios.index') }}">
                Usuários
            </a>
        </li>
        @endcan
    </ul>
    @endcan

    @canany(['Listar Fornecedor', 'Listar Licitacao', 'Listar Solicitacao', 'Listar Processo'])
    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted font-weight-bold">
        <span><i class="fa fa-exchange-alt fa-fw"></i> Movimentações</span>
    </h6>
    <ul class="nav flex-column mb-2 ml-3">
        @can('Listar Fornecedor')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('movimentacoes/fornecedores*'))? 'active': ''}}" href="{{ route('fornecedores.index') }}">
                Fornecedores
            </a>
        </li>
        @endcan
        @can('Listar Licitacao')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('movimentacoes/licitacoes*'))? 'active': ''}}" href="{{ route('licitacoes.index') }}">
                Licitações
            </a>
        </li>
        @endcan
        @can('Listar Solicitacao')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('movimentacoes/solicitacoes*'))? 'active': ''}}" href="{{ route('solicitacoes.index') }}">
                Solicitações
                @if($resources and $resources->solicitacoes_pendentes() > 0) &nbsp;<span class="badge badge-danger">{{ $resources->solicitacoes_pendentes() }}</span>@endif
                @if($resources and $resources->solicitacoes_andamento() > 0) &nbsp;<span class="badge badge-warning">{{ $resources->solicitacoes_andamento() }}</span>@endif
            </a>
        </li>
        @endcan
        @can('Listar Processo')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('movimentacoes/processos*'))? 'active': ''}}" href="{{ route('processos.index') }}">
                Processos
            </a>
        </li>
        @endcan
    </ul>
    @endcan

    @canany(['Consultar Usuario', 'Consultar Licitacao', 'Consultar Solicitacao', 'Consultar Processo'])
    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted font-weight-bold">
        <span><i class="fa fa-search fa-fw"></i> Consultas</span>
    </h6>
    <ul class="nav flex-column mb-2 ml-3">
        @can('Consultar Usuario')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('consultas/usuarios*'))? 'active': ''}}" href="{{ route('consultas.usuarios', ['tipo' => 'logs']) }}">
                Usuários
            </a>
        </li>
        @endcan
        @can('Consultar Licitacao')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('consultas/licitacoes*'))? 'active': ''}}" href="{{ route('consultas.licitacoes', ['tipo' => 'logs']) }}">
                Licitações
            </a>
        </li>
        @endcan
        @can('Consultar Solicitacao')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('consultas/solicitacoes*'))? 'active': ''}}" href="{{ route('consultas.solicitacoes', ['tipo' => 'logs']) }}">
                Solicitações
            </a>
        </li>
        @endcan
        @can('Consultar Processo')
        <li class="nav-item">
            <a class="nav-link {{(request()->is('consultas/processos*'))? 'active': ''}}" href="{{ route('consultas.processos', ['tipo' => 'logs']) }}">
                Processos
            </a>
        </li>
        @endcan
    </ul>
    @endcan
</div>
