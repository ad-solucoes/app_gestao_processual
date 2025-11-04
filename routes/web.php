<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\NotificacaoController;
use App\Http\Controllers\PermissaoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ModalidadeController;
use App\Http\Controllers\UnidadeOrcamentariaController;
use App\Http\Controllers\ProjetoAtividadeController;
use App\Http\Controllers\ElementoDespesaController;
use App\Http\Controllers\SubelementoDespesaController;
use App\Http\Controllers\ProgramaController;
use App\Http\Controllers\AgrupamentoAssuntoController;
use App\Http\Controllers\AssuntoController;
use App\Http\Controllers\FonteRecursoController;
use App\Http\Controllers\EnderecoEntregaController;
use App\Http\Controllers\OrgaoController;
use App\Http\Controllers\TipoDocumentoController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\LicitacaoController;
use App\Http\Controllers\LicitacaoItemController;
use App\Http\Controllers\LicitacaoItemTempController;
use App\Http\Controllers\SolicitacaoController;
use App\Http\Controllers\SolicitacaoItemController;
use App\Http\Controllers\SolicitacaoItemTempController;
use App\Http\Controllers\ProcessoController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\AjaxDataController;

use Illuminate\Support\Facades\Notification;
use App\Notifications\Notificacao;

Route::get('/limpar', function() {
    Artisan::call('optimize:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    
    return redirect()->back();
});

Route::get('/senhas', function () {
    $pdf = PDF::loadView('senha', [
        'senha_inicial' => '57',
        'senha_final' => '64'
    ]);

    $pdf->setPaper('a4', 'landscape'); //portrait / landscape
    return $pdf->stream('senhas.pdf');
});

Route::get('/', function () {
    return redirect()->route('home');
})->name('index');

Route::get('/notification', function () {
    $usuarios = \App\Models\User::where('id', 1)->get();

    Notification::send(
        $usuarios, 
        new Notificacao([
            'title' => 'Solicitação nº 456789 foi processada!',
            'description' => 'Solicitação nº 456789 foi processada!',
            'url' => url('/')
        ])
    );

    echo 'Notificação enviada';
});

Auth::routes(['verify' => false]);

Route::get('/verifica_email', [HomeController::class, 'verifica_email'])->name('verifica_email');
Route::post('/enviado_verificando_email', [HomeController::class, 'enviado_verificando_email'])->name('enviado_verificando_email');
Route::get('/validar_verificando_email', [HomeController::class, 'validar_verificando_email'])->name('validar_verificando_email');

Route::get('/mudar_senha_provisoria', [HomeController::class, 'mudar_senha_provisoria'])->name('mudar_senha_provisoria');
Route::post('/senha_save', [HomeController::class, 'senha_save'])->name('senha_save');

Route::group(['middleware' => ['auth']], function(){

    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('/pesquisar', [HomeController::class, 'pesquisar'])->name('pesquisar');
    Route::get('/buscar_processo/{processo:processo_numero}', [HomeController::class, 'buscar_processo'])->name('buscar_processo');

    Route::get('/logs_atividade_usuario', [HomeController::class, 'logs_atividade_usuario'])->name('logs_atividade_usuario');
    Route::get('/perfil_usuario', [HomeController::class, 'perfil_usuario'])->name('perfil_usuario');
    Route::get('/mudar_senha', [HomeController::class, 'mudarSenha'])->name('mudar_senha');

    Route::get('/aviso_ano_letivo', [HomeController::class, 'aviso_ano_letivo'])->name('aviso_ano_letivo');

    Route::post('notificacoes.listagem', [HomeController::class, 'notificacoes'])->name('notificacoes.listagem');
    Route::get('marcar.lido', [HomeController::class, 'marcarNotificacao'])->name('marcar.lido');

    Route::get('/configuracoes/{tab?}', [ConfiguracaoController::class, 'index'])->name('configuracoes');
    Route::post('/configuracoes', [ConfiguracaoController::class, 'save'])->name('configuracoes.save');

    Route::group(['middleware' => ['verificaSenhaProvisoria']], function () {

        /* Gerenciamentos */
        Route::prefix('/gerenciamentos')->group(function(){

            /* Notificações */
            Route::prefix('/notificacoes')->name('notificacoes.')->group(function(){
                Route::get('/', [NotificacaoController::class, 'index'])->name('index');
                Route::get('/{notificacao}/exibir', [NotificacaoController::class, 'show'])->name('show');
                Route::delete('/{notificacao}/destroy', [NotificacaoController::class, 'destroy'])->name('destroy');
            });/* End Notificações */

            /* Permissões */
            Route::prefix('/permissoes')->name('permissoes.')->group(function(){
                Route::get('/', [PermissaoController::class, 'index'])->name('index');
                Route::get('/adicionar', [PermissaoController::class, 'create'])->name('create');
                Route::post('/store', [PermissaoController::class, 'store'])->name('store');
                Route::get('/{permissao}/editar', [PermissaoController::class, 'edit'])->name('edit');
                Route::get('/{permissao}/exibir', [PermissaoController::class, 'show'])->name('show');
                Route::put('/{permissao}/update', [PermissaoController::class, 'update'])->name('update');
                Route::delete('/{permissao}/destroy', [PermissaoController::class, 'destroy'])->name('destroy');
            });/* End Permissões */

            /* Perfis */
            Route::prefix('/perfis')->name('perfis.')->group(function(){
                Route::get('/', [PerfilController::class, 'index'])->name('index');
                Route::get('/adicionar', [PerfilController::class, 'create'])->name('create');
                Route::post('/store', [PerfilController::class, 'store'])->name('store');
                Route::get('/{perfil}/editar', [PerfilController::class, 'edit'])->name('edit');
                Route::get('/{perfil}/exibir', [PerfilController::class, 'show'])->name('show');
                Route::put('/{perfil}/update', [PerfilController::class, 'update'])->name('update');
                Route::delete('/{perfil}/destroy', [PerfilController::class, 'destroy'])->name('destroy');
                Route::get('/{perfil}/permissoes', [PerfilController::class, 'permissoes'])->name('permissoes');
                Route::put('/{perfil}/permissoes/sync', [PerfilController::class, 'permissoesSync'])->name('permissoesSync');
            });/* End Perfis */

            /* Usuários */
            Route::prefix('/usuarios')->name('usuarios.')->group(function(){
                Route::get('/', [UsuarioController::class, 'index'])->name('index');
                Route::get('/adicionar', [UsuarioController::class, 'create'])->name('create');
                Route::post('/store', [UsuarioController::class, 'store'])->name('store');
                Route::get('/{usuario}/editar', [UsuarioController::class, 'edit'])->name('edit');
                Route::get('/{usuario}/exibir', [UsuarioController::class, 'show'])->name('show');
                Route::put('/{usuario}/update', [UsuarioController::class, 'update'])->name('update');
                Route::post('/{usuario}/resetar', [UsuarioController::class, 'resetar'])->name('resetar');
                Route::post('/{usuario}/enviar_senha', [UsuarioController::class, 'enviar_senha'])->name('enviar_senha');
                Route::post('/{usuario}/enviar_whatsapp', [UsuarioController::class, 'enviar_whatsapp'])->name('enviar_whatsapp');
                Route::delete('/{usuario}/destroy', [UsuarioController::class, 'destroy'])->name('destroy');
                Route::get('/{usuario}/perfis', [UsuarioController::class, 'perfis'])->name('perfis');
                Route::put('/{usuario}/perfis/sync', [UsuarioController::class, 'perfisSync'])->name('perfisSync');
            });/* End Usuários */

        });/* End Gerenciamentos */

        /* Cadastros */
        Route::prefix('/cadastros')->group(function(){

            /* Modalidades */
            Route::prefix('/modalidades')->name('modalidades.')->group(function(){
                Route::get('/', [ModalidadeController::class, 'index'])->name('index');
                Route::get('/adicionar', [ModalidadeController::class, 'create'])->name('create');
                Route::post('/store', [ModalidadeController::class, 'store'])->name('store');
                Route::get('/{modalidade}/editar', [ModalidadeController::class, 'edit'])->name('edit');
                Route::get('/{modalidade}/exibir', [ModalidadeController::class, 'show'])->name('show');
                Route::put('/{modalidade}/update', [ModalidadeController::class, 'update'])->name('update');
                Route::delete('/{modalidade}/destroy', [ModalidadeController::class, 'destroy'])->name('destroy');
            });/* End Modalidades */

            /* Unidades Orçamentária */
            Route::prefix('/unidades_orcamentaria')->name('unidades_orcamentaria.')->group(function(){
                Route::get('/', [UnidadeOrcamentariaController::class, 'index'])->name('index');
                Route::get('/adicionar', [UnidadeOrcamentariaController::class, 'create'])->name('create');
                Route::post('/store', [UnidadeOrcamentariaController::class, 'store'])->name('store');
                Route::get('/{unidade_orcamentaria}/editar', [UnidadeOrcamentariaController::class, 'edit'])->name('edit');
                Route::get('/{unidade_orcamentaria}/exibir', [UnidadeOrcamentariaController::class, 'show'])->name('show');
                Route::put('/{unidade_orcamentaria}/update', [UnidadeOrcamentariaController::class, 'update'])->name('update');
                Route::delete('/{unidade_orcamentaria}/destroy', [UnidadeOrcamentariaController::class, 'destroy'])->name('destroy');
            });/* End Unidades Orçamentária */

            /* Projetos/Atividades */
            Route::prefix('/projetos_atividade')->name('projetos_atividade.')->group(function(){
                Route::get('/', [ProjetoAtividadeController::class, 'index'])->name('index');
                Route::get('/adicionar', [ProjetoAtividadeController::class, 'create'])->name('create');
                Route::post('/store', [ProjetoAtividadeController::class, 'store'])->name('store');
                Route::get('/{projeto_atividade}/editar', [ProjetoAtividadeController::class, 'edit'])->name('edit');
                Route::get('/{projeto_atividade}/exibir', [ProjetoAtividadeController::class, 'show'])->name('show');
                Route::put('/{projeto_atividade}/update', [ProjetoAtividadeController::class, 'update'])->name('update');
                Route::delete('/{projeto_atividade}/destroy', [ProjetoAtividadeController::class, 'destroy'])->name('destroy');
            });/* End Projetos/Atividades */

            /* Elementos de Despesa */
            Route::prefix('/elementos_despesa')->name('elementos_despesa.')->group(function(){
                Route::get('/', [ElementoDespesaController::class, 'index'])->name('index');
                Route::get('/adicionar', [ElementoDespesaController::class, 'create'])->name('create');
                Route::post('/store', [ElementoDespesaController::class, 'store'])->name('store');
                Route::get('/{elemento_despesa}/editar', [ElementoDespesaController::class, 'edit'])->name('edit');
                Route::get('/{elemento_despesa}/exibir', [ElementoDespesaController::class, 'show'])->name('show');
                Route::put('/{elemento_despesa}/update', [ElementoDespesaController::class, 'update'])->name('update');
                Route::delete('/{elemento_despesa}/destroy', [ElementoDespesaController::class, 'destroy'])->name('destroy');
            });/* End Elementos de Despesa */

            /* Subelementos de Despesa */
            Route::prefix('/subelementos_despesa')->name('subelementos_despesa.')->group(function(){
                Route::get('/', [SubelementoDespesaController::class, 'index'])->name('index');
                Route::get('/adicionar', [SubelementoDespesaController::class, 'create'])->name('create');
                Route::post('/store', [SubelementoDespesaController::class, 'store'])->name('store');
                Route::get('/{subelemento_despesa}/editar', [SubelementoDespesaController::class, 'edit'])->name('edit');
                Route::get('/{subelemento_despesa}/exibir', [SubelementoDespesaController::class, 'show'])->name('show');
                Route::put('/{subelemento_despesa}/update', [SubelementoDespesaController::class, 'update'])->name('update');
                Route::delete('/{subelemento_despesa}/destroy', [SubelementoDespesaController::class, 'destroy'])->name('destroy');
            });/* End Subelementos de Despesa */

            /* Programas */
            Route::prefix('/programas')->name('programas.')->group(function(){
                Route::get('/', [ProgramaController::class, 'index'])->name('index');
                Route::get('/adicionar', [ProgramaController::class, 'create'])->name('create');
                Route::post('/store', [ProgramaController::class, 'store'])->name('store');
                Route::get('/{programa}/editar', [ProgramaController::class, 'edit'])->name('edit');
                Route::get('/{programa}/exibir', [ProgramaController::class, 'show'])->name('show');
                Route::put('/{programa}/update', [ProgramaController::class, 'update'])->name('update');
                Route::delete('/{programa}/destroy', [ProgramaController::class, 'destroy'])->name('destroy');
            });/* End Programas */

            /* Agrupamentos de Assunto */
            Route::prefix('/agrupamentos_assunto')->name('agrupamentos_assunto.')->group(function(){
                Route::get('/', [AgrupamentoAssuntoController::class, 'index'])->name('index');
                Route::get('/adicionar', [AgrupamentoAssuntoController::class, 'create'])->name('create');
                Route::post('/store', [AgrupamentoAssuntoController::class, 'store'])->name('store');
                Route::get('/{agrupamento_assunto}/editar', [AgrupamentoAssuntoController::class, 'edit'])->name('edit');
                Route::get('/{agrupamento_assunto}/exibir', [AgrupamentoAssuntoController::class, 'show'])->name('show');
                Route::put('/{agrupamento_assunto}/update', [AgrupamentoAssuntoController::class, 'update'])->name('update');
                Route::delete('/{agrupamento_assunto}/destroy', [AgrupamentoAssuntoController::class, 'destroy'])->name('destroy');
            });/* End Agrupamentos de Assunto */

            /* Assuntos */
            Route::prefix('/assuntos')->name('assuntos.')->group(function(){
                Route::get('/', [AssuntoController::class, 'index'])->name('index');
                Route::get('/adicionar', [AssuntoController::class, 'create'])->name('create');
                Route::post('/store', [AssuntoController::class, 'store'])->name('store');
                Route::get('/{assunto}/editar', [AssuntoController::class, 'edit'])->name('edit');
                Route::get('/{assunto}/exibir', [AssuntoController::class, 'show'])->name('show');
                Route::put('/{assunto}/update', [AssuntoController::class, 'update'])->name('update');
                Route::delete('/{assunto}/destroy', [AssuntoController::class, 'destroy'])->name('destroy');
            });/* End Assuntos */

            /* Fontes de Recurso */
            Route::prefix('/fontes_recurso')->name('fontes_recurso.')->group(function(){
                Route::get('/', [FonteRecursoController::class, 'index'])->name('index');
                Route::get('/adicionar', [FonteRecursoController::class, 'create'])->name('create');
                Route::post('/store', [FonteRecursoController::class, 'store'])->name('store');
                Route::get('/{fonte_recurso}/editar', [FonteRecursoController::class, 'edit'])->name('edit');
                Route::get('/{fonte_recurso}/exibir', [FonteRecursoController::class, 'show'])->name('show');
                Route::put('/{fonte_recurso}/update', [FonteRecursoController::class, 'update'])->name('update');
                Route::delete('/{fonte_recurso}/destroy', [FonteRecursoController::class, 'destroy'])->name('destroy');
            });/* End Fontes de Recurso */

            /* Endereços de Entrega */
            Route::prefix('/enderecos_entrega')->name('enderecos_entrega.')->group(function(){
                Route::get('/', [EnderecoEntregaController::class, 'index'])->name('index');
                Route::get('/adicionar', [EnderecoEntregaController::class, 'create'])->name('create');
                Route::post('/store', [EnderecoEntregaController::class, 'store'])->name('store');
                Route::get('/{endereco_entrega}/editar', [EnderecoEntregaController::class, 'edit'])->name('edit');
                Route::get('/{endereco_entrega}/exibir', [EnderecoEntregaController::class, 'show'])->name('show');
                Route::put('/{endereco_entrega}/update', [EnderecoEntregaController::class, 'update'])->name('update');
                Route::delete('/{endereco_entrega}/destroy', [EnderecoEntregaController::class, 'destroy'])->name('destroy');
            });/* End Endereços de Entrega */

            /* Orgãos */
            Route::prefix('/orgaos')->name('orgaos.')->group(function(){
                Route::get('/', [OrgaoController::class, 'index'])->name('index');
                Route::get('/adicionar', [OrgaoController::class, 'create'])->name('create');
                Route::post('/store', [OrgaoController::class, 'store'])->name('store');
                Route::get('/{orgao}/editar', [OrgaoController::class, 'edit'])->name('edit');
                Route::get('/{orgao}/exibir', [OrgaoController::class, 'show'])->name('show');
                Route::put('/{orgao}/update', [OrgaoController::class, 'update'])->name('update');
                Route::delete('/{orgao}/destroy', [OrgaoController::class, 'destroy'])->name('destroy');
            });/* End Orgãos */

            /* Tipos de Documento */
            Route::prefix('/tipos_documento')->name('tipos_documento.')->group(function(){
                Route::get('/', [TipoDocumentoController::class, 'index'])->name('index');
                Route::get('/adicionar', [TipoDocumentoController::class, 'create'])->name('create');
                Route::post('/store', [TipoDocumentoController::class, 'store'])->name('store');
                Route::get('/{tipo_documento}/editar', [TipoDocumentoController::class, 'edit'])->name('edit');
                Route::get('/{tipo_documento}/exibir', [TipoDocumentoController::class, 'show'])->name('show');
                Route::put('/{tipo_documento}/update', [TipoDocumentoController::class, 'update'])->name('update');
                Route::delete('/{tipo_documento}/destroy', [TipoDocumentoController::class, 'destroy'])->name('destroy');
            });/* End Tipos de Documento */
        
        });/* End Cadastros */

        /* Movimentações */
        Route::prefix('/movimentacoes')->group(function(){

            /* Fornecedores */
            Route::prefix('/fornecedores')->name('fornecedores.')->group(function(){
                Route::get('/', [FornecedorController::class, 'index'])->name('index');
                Route::get('/adicionar', [FornecedorController::class, 'create'])->name('create');
                Route::post('/store', [FornecedorController::class, 'store'])->name('store');
                Route::get('/{fornecedor}/editar', [FornecedorController::class, 'edit'])->name('edit');
                Route::get('/{fornecedor}/exibir', [FornecedorController::class, 'show'])->name('show');
                Route::put('/{fornecedor}/update', [FornecedorController::class, 'update'])->name('update');
                Route::delete('/{fornecedor}/destroy', [FornecedorController::class, 'destroy'])->name('destroy');
            });/* End Fornecedores */

            /* Licitações */
            Route::prefix('/licitacoes')->name('licitacoes.')->group(function(){
                Route::get('/', [LicitacaoController::class, 'index'])->name('index');
                Route::get('/adicionar', [LicitacaoController::class, 'create'])->name('create');
                Route::post('/store', [LicitacaoController::class, 'store'])->name('store');
                Route::get('/{licitacao}/editar', [LicitacaoController::class, 'edit'])->name('edit');
                Route::get('/{licitacao}/exibir', [LicitacaoController::class, 'show'])->name('show');
                Route::put('/{licitacao}/update', [LicitacaoController::class, 'update'])->name('update');
                Route::delete('/{licitacao}/destroy', [LicitacaoController::class, 'destroy'])->name('destroy');
                Route::get('/{licitacao}/excluir_copia/{fonte?}', [LicitacaoController::class, 'excluir_copia'])->name('excluir_copia');

                /* Itens */
                Route::prefix('/{licitacao}/itens')->name('itens.')->group(function(){
                    Route::get('/adicionar', [LicitacaoItemController::class, 'create'])->name('create');
                    Route::post('/store', [LicitacaoItemController::class, 'store'])->name('store');
                    Route::get('/{item}/editar', [LicitacaoItemController::class, 'edit'])->name('edit');
                    Route::get('/{item}/exibir', [LicitacaoItemController::class, 'show'])->name('show');
                    Route::put('/{item}/update', [LicitacaoItemController::class, 'update'])->name('update');
                    Route::delete('/{item}/destroy', [LicitacaoItemController::class, 'destroy'])->name('destroy');
                });/* End Itens */

                Route::get('/download_model_import', [LicitacaoController::class, 'download_model_import'])->name('download_model_import');

                Route::get('/{licitacao}/importar', [LicitacaoController::class, 'importForm'])->name('import');
                Route::post('/{licitacao}/import/save', [LicitacaoController::class, 'importSave'])->name('import.save');
                Route::get('/{licitacao}/exportar/{tipo}', [LicitacaoController::class, 'export'])->name('export');
                Route::post('/{licitacao}/transferir', [LicitacaoController::class, 'transferir'])->name('transferir');
                Route::post('/{licitacao}/limpar_importacao', [LicitacaoController::class, 'limpar_importacao'])->name('limpar_importacao');

                /* Itens Temp */
                Route::prefix('/{licitacao}/temps')->name('temps.')->group(function(){
                    Route::get('/{temp}/editar', [LicitacaoItemTempController::class, 'edit'])->name('edit');
                    Route::get('/{temp}/exibir', [LicitacaoItemTempController::class, 'show'])->name('show');
                    Route::put('/{temp}/update', [LicitacaoItemTempController::class, 'update'])->name('update');
                    Route::delete('/{temp}/destroy', [LicitacaoItemTempController::class, 'destroy'])->name('destroy');
                });/* End Itens Temp */

            });/* End Licitações */

            /* Solicitações */
            Route::prefix('/solicitacoes')->name('solicitacoes.')->group(function(){
                Route::get('/', [SolicitacaoController::class, 'index'])->name('index');
                Route::get('/adicionar', [SolicitacaoController::class, 'create'])->name('create');
                Route::post('/store', [SolicitacaoController::class, 'store'])->name('store');
                Route::get('/{solicitacao}/editar', [SolicitacaoController::class, 'edit'])->name('edit');
                Route::get('/{solicitacao}/exibir', [SolicitacaoController::class, 'show'])->name('show');
                Route::put('/{solicitacao}/update', [SolicitacaoController::class, 'update'])->name('update');
                Route::delete('/{solicitacao}/destroy', [SolicitacaoController::class, 'destroy'])->name('destroy');

                /* Itens */
                Route::prefix('/{solicitacao}/itens')->name('itens.')->group(function(){
                    Route::get('/adicionar', [SolicitacaoItemController::class, 'create'])->name('create');
                    Route::post('/store', [SolicitacaoItemController::class, 'store'])->name('store');
                    Route::get('/{item}/editar', [SolicitacaoItemController::class, 'edit'])->name('edit');
                    Route::get('/{item}/exibir', [SolicitacaoItemController::class, 'show'])->name('show');
                    Route::put('/{item}/update', [SolicitacaoItemController::class, 'update'])->name('update');
                    Route::delete('/{item}/destroy', [SolicitacaoItemController::class, 'destroy'])->name('destroy');
                });/* End Itens */

                Route::get('/download_model_import', [SolicitacaoController::class, 'download_model_import'])->name('download_model_import');

                Route::get('/{solicitacao}/importar', [SolicitacaoController::class, 'importForm'])->name('import');
                Route::post('/{solicitacao}/import/save', [SolicitacaoController::class, 'importSave'])->name('import.save');
                Route::get('/{solicitacao}/exportar/{tipo}', [SolicitacaoController::class, 'export'])->name('export');
                Route::post('/{solicitacao}/transferir', [SolicitacaoController::class, 'transferir'])->name('transferir');
                Route::post('/{solicitacao}/limpar_importacao', [SolicitacaoController::class, 'limpar_importacao'])->name('limpar_importacao');

                /* Itens Temp */
                Route::prefix('/{solicitacao}/temps')->name('temps.')->group(function(){
                    Route::get('/{temp}/editar', [SolicitacaoItemTempController::class, 'edit'])->name('edit');
                    Route::get('/{temp}/exibir', [SolicitacaoItemTempController::class, 'show'])->name('show');
                    Route::put('/{temp}/update', [SolicitacaoItemTempController::class, 'update'])->name('update');
                    Route::delete('/{temp}/destroy', [SolicitacaoItemTempController::class, 'destroy'])->name('destroy');
                });/* End Itens Temp */

                Route::get('/{solicitacao}/impressao', [SolicitacaoController::class, 'impressao'])->name('impressao');

            });/* End Solicitações */

            /* Processos */
            Route::prefix('/processos')->name('processos.')->group(function(){
                Route::get('/', [ProcessoController::class, 'index'])->name('index');
                Route::get('/adicionar', [ProcessoController::class, 'create'])->name('create');
                Route::post('/store', [ProcessoController::class, 'store'])->name('store');
                Route::get('/{processo}/editar', [ProcessoController::class, 'edit'])->name('edit');
                Route::get('/{processo}/exibir', [ProcessoController::class, 'show'])->name('show');
                Route::put('/{processo}/update', [ProcessoController::class, 'update'])->name('update');
                Route::delete('/{processo}/destroy', [ProcessoController::class, 'destroy'])->name('destroy');

                Route::get('/{processo}/impressao/{tipo?}', [ProcessoController::class, 'impressao'])->name('impressao');

            });/* End Processos */
        
        });/* End Movimentações */

        /* Consultas */
        Route::prefix('/consultas')->name('consultas.')->group(function(){
            Route::get('/usuarios/{tipo?}', [ConsultaController::class, 'usuarios'])->name('usuarios');
            Route::get('/licitacoes/{tipo?}', [ConsultaController::class, 'licitacoes'])->name('licitacoes');
            Route::get('/solicitacoes/{tipo?}', [ConsultaController::class, 'solicitacoes'])->name('solicitacoes');
            Route::get('/processos/{tipo?}', [ConsultaController::class, 'processos'])->name('processos');

            Route::post('/impressao/{consulta}', [ConsultaController::class, 'impressao'])->name('impressao');
        });/* End Consultas */

        /* Logs de Atividade */
        Route::prefix('/logs_atividade')->name('logs_atividade.')->group(function(){
            Route::get('/', [LogController::class, 'index'])->name('index');
            Route::get('/{log}/exibir', [LogController::class, 'show'])->name('show');
            Route::delete('/destroy', [LogController::class, 'destroy'])->name('destroy');
        });/* End Logs de Atividade */

        /* Ajax Data */
        Route::post('/ajaxRequest/fornecedores_licitacoes', [AjaxDataController::class, 'fornecedores_licitacoes'])->name('ajaxRequest.fornecedores_licitacoes');
        Route::post('/ajaxRequest/solicitacao_single', [AjaxDataController::class, 'solicitacao_single'])->name('ajaxRequest.solicitacao_single');
        /* End Ajax Data */
    });

});/* End Auth */
