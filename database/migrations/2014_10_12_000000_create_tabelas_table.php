<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTabelasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('elementos_despesa', function (Blueprint $table) {
            $table->bigIncrements('elemento_despesa_id');
            $table->string('elemento_despesa_codigo', 15)->unique();
            $table->string('elemento_despesa_nome', 125)->unique();
            $table->boolean('elemento_despesa_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('subelementos_despesa', function (Blueprint $table) {
            $table->bigIncrements('subelemento_despesa_id');
            $table->string('subelemento_despesa_codigo', 15)->unique();
            $table->string('subelemento_despesa_nome', 125)->unique();
            $table->boolean('subelemento_despesa_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('orgaos', function (Blueprint $table) {
            $table->bigIncrements('orgao_id');
            $table->string('orgao_nome')->unique();
            $table->string('orgao_sigla', 55)->unique();
            $table->string('orgao_endereco');
            $table->boolean('orgao_requisitante')->default(0);
            $table->string('orgao_gestor_nome')->nullable();
            $table->string('orgao_funcao')->nullable();
            $table->string('orgao_portaria_numero')->nullable();
            $table->string('orgao_logo')->nullable();
            $table->boolean('orgao_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('unidades_orcamentaria', function (Blueprint $table) {
            $table->bigIncrements('unidade_orcamentaria_id');
            $table->bigInteger('unidade_orcamentaria_orgao_id')->unsigned();
            $table->string('unidade_orcamentaria_codigo', 15);
            $table->string('unidade_orcamentaria_nome', 125);
            $table->boolean('unidade_orcamentaria_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('unidade_orcamentaria_orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('projetos_atividade', function (Blueprint $table) {
            $table->bigIncrements('projeto_atividade_id');
            $table->bigInteger('projeto_atividade_orgao_id')->unsigned();
            $table->string('projeto_atividade_codigo', 15);
            $table->string('projeto_atividade_nome', 125);
            $table->boolean('projeto_atividade_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('projeto_atividade_orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('programas', function (Blueprint $table) {
            $table->bigIncrements('programa_id');
            $table->bigInteger('programa_orgao_id')->unsigned();
            $table->string('programa_codigo', 15);
            $table->string('programa_nome', 125);
            $table->boolean('programa_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('programa_orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('agrupamentos_assunto', function (Blueprint $table) {
            $table->bigIncrements('agrupamento_assunto_id');
            $table->string('agrupamento_assunto_nome')->unique();
            $table->boolean('agrupamento_assunto_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('assuntos', function (Blueprint $table) {
            $table->bigIncrements('assunto_id');
            $table->bigInteger('assunto_agrupamento_id')->unsigned();
            $table->bigInteger('assunto_orgao_id')->unsigned();
            $table->string('assunto_nome');
            $table->boolean('assunto_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('assunto_agrupamento_id')->references('agrupamento_assunto_id')->on('agrupamentos_assunto')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('assunto_orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('fontes_recurso', function (Blueprint $table) {
            $table->bigIncrements('fonte_recurso_id');
            $table->bigInteger('fonte_recurso_orgao_id')->unsigned();
            $table->string('fonte_recurso_nome');
            $table->boolean('fonte_recurso_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('fonte_recurso_orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('enderecos_entrega', function (Blueprint $table) {
            $table->bigIncrements('endereco_entrega_id');
            $table->bigInteger('endereco_entrega_orgao_id')->unsigned();
            $table->string('endereco_entrega_nome');
            $table->boolean('endereco_entrega_padrao')->default(0);
            $table->boolean('endereco_entrega_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('endereco_entrega_orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('orgao_id')->unsigned()->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('contato', 25);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('admin')->default(0);
            $table->boolean('is_provisional')->default(1);
            $table->string('password_provisional', 55)->nullable();
            $table->string('last_login_at', 25)->nullable();
            $table->string('last_login_ip', 25)->nullable();
            $table->string('token_access')->nullable();
            $table->bigInteger('telegram_id')->nullable();
            $table->boolean('status')->default(1);
            $table->rememberToken();
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('fornecedores', function (Blueprint $table) {
            $table->bigIncrements('fornecedor_id');
            $table->string('fornecedor_nome', 125);
            $table->string('fornecedor_tipo_pessoa', 10);
            $table->string('fornecedor_documento_cpf', 15)->unique()->nullable();
            $table->string('fornecedor_documento_cnpj', 25)->unique()->nullable();
            $table->string('fornecedor_endereco');
            $table->string('fornecedor_contato', 25)->nullable();
            $table->string('fornecedor_email', 125)->nullable();
            $table->boolean('fornecedor_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('modalidades', function (Blueprint $table) {
            $table->bigIncrements('modalidade_id');
            $table->string('modalidade_nome')->unique();
            $table->boolean('modalidade_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('licitacoes', function (Blueprint $table) {
            $table->bigIncrements('licitacao_id');
            $table->bigInteger('licitacao_orgao_id')->unsigned()->nullable();
            $table->bigInteger('licitacao_fornecedor_id')->unsigned();
            $table->bigInteger('licitacao_modalidade_id')->unsigned();
            $table->string('licitacao_numero', 25);
            $table->string('licitacao_ata_numero_ano')->nullable();
            $table->string('licitacao_representante_nome', 125)->nullable();
            $table->string('licitacao_representante_cpf', 15)->nullable();
            $table->string('licitacao_representante_rg', 25)->nullable();
            $table->date('licitacao_data_inicio');
            $table->date('licitacao_data_termino');
            $table->string('licitacao_contrato_upload')->nullable();
            $table->boolean('licitacao_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('licitacao_orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('licitacao_fornecedor_id')->references('fornecedor_id')->on('fornecedores')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('licitacao_modalidade_id')->references('modalidade_id')->on('modalidades')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('licitacoes_itens', function (Blueprint $table) {
            $table->bigIncrements('li_id');
            $table->bigInteger('li_licitacao_id')->unsigned();
            $table->string('li_item');
            $table->text('li_objeto');
            $table->string('li_unidade')->nullable();
            $table->string('li_marca')->nullable();
            $table->string('li_modelo')->nullable();
            $table->string('li_quantidade');
            $table->double('li_valor_unitario')->nullable();
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('li_licitacao_id')->references('licitacao_id')->on('licitacoes')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('licitacoes_itens_temp', function (Blueprint $table) {
            $table->bigIncrements('li_id');
            $table->bigInteger('li_licitacao_id')->unsigned();
            $table->string('li_item');
            $table->text('li_objeto');
            $table->string('li_unidade')->nullable();
            $table->string('li_marca')->nullable();
            $table->string('li_modelo')->nullable();
            $table->string('li_quantidade');
            $table->double('li_valor_unitario')->nullable();
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('li_licitacao_id')->references('licitacao_id')->on('licitacoes')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('tipos_documento', function (Blueprint $table) {
            $table->bigIncrements('tipo_documento_id');
            $table->string('tipo_documento_nome')->unique();
            $table->boolean('tipo_documento_status')->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('solicitacoes', function (Blueprint $table) {
            $table->bigIncrements('solicitacao_id');
            $table->bigInteger('solicitacao_orgao_id')->unsigned();
            $table->bigInteger('solicitacao_fornecedor_id')->unsigned()->nullable();
            $table->bigInteger('solicitacao_licitacao_id')->unsigned()->nullable();
            $table->string('solicitacao_tipo', 1);
            $table->boolean('solicitacao_licitado');
            $table->string('solicitacao_numero', 15);
            $table->string('solicitacao_numero_oficio')->nullable();
            $table->string('solicitacao_assunto');
            $table->bigInteger('solicitacao_fonte_recurso_id')->unsigned();
            $table->string('solicitacao_objeto')->nullable();
            $table->text('solicitacao_justificativa')->nullable();
            $table->string('solicitacao_local_entrega')->nullable();
            $table->string('solicitacao_demais_informacoes')->nullable();
            $table->bigInteger('solicitacao_tipo_documento_id')->unsigned()->nullable();
            $table->string('solicitacao_numero_documento_pagamento', 15)->nullable();
            $table->double('solicitacao_valor_pagamento')->nullable();
            $table->string('solicitacao_observacao_pagamento')->nullable();
            $table->date('solicitacao_data');
            $table->string('solicitacao_status', 1)->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('solicitacao_orgao_id')->references('orgao_id')->on('orgaos')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('solicitacao_fornecedor_id')->references('fornecedor_id')->on('fornecedores')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('solicitacao_licitacao_id')->references('licitacao_id')->on('licitacoes')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('solicitacao_tipo_documento_id')->references('tipo_documento_id')->on('tipos_documento')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('solicitacao_fonte_recurso_id')->references('fonte_recurso_id')->on('fontes_recurso')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('solicitacoes_itens', function (Blueprint $table) {
            $table->bigIncrements('si_id');
            $table->bigInteger('si_solicitacao_id')->unsigned();
            $table->bigInteger('si_item_vinculo_id')->unsigned()->nullable();
            $table->string('si_item')->nullable();
            $table->text('si_objeto');
            $table->string('si_unidade')->nullable();
            $table->string('si_marca')->nullable();
            $table->string('si_modelo')->nullable();
            $table->string('si_quantidade');
            $table->double('si_valor_unitario')->nullable();
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('si_solicitacao_id')->references('solicitacao_id')->on('solicitacoes')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('si_item_vinculo_id')->references('li_id')->on('licitacoes_itens')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('solicitacoes_itens_temp', function (Blueprint $table) {
            $table->bigIncrements('si_id');
            $table->bigInteger('si_solicitacao_id')->unsigned();
            $table->string('si_item');
            $table->text('si_objeto');
            $table->string('si_unidade')->nullable();
            $table->string('si_marca')->nullable();
            $table->string('si_modelo')->nullable();
            $table->string('si_quantidade');
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('si_solicitacao_id')->references('solicitacao_id')->on('solicitacoes')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('processos', function (Blueprint $table) {
            $table->bigIncrements('processo_id');
            $table->bigInteger('processo_solicitacao_id')->unsigned();
            $table->string('processo_numero', 20)->unique();
            $table->date('processo_data');

            $table->boolean('processo_despacho_providencias')->default(0);
            $table->date('processo_data_despacho_providencias')->nullable();

            $table->boolean('processo_solicitacao_orcamentaria')->default(0);
            $table->date('processo_data_solicitacao_orcamentaria')->nullable();

            $table->boolean('processo_solicitacao_execucao')->default(0);
            $table->bigInteger('processo_unidade_orc_id')->unsigned()->nullable();
            $table->bigInteger('processo_projeto_at_id')->unsigned()->nullable();
            $table->bigInteger('processo_elemento_desp_id')->unsigned()->nullable();
            $table->bigInteger('processo_subelemento_desp_id')->unsigned()->nullable();
            $table->bigInteger('processo_programa_id')->unsigned()->nullable();
            $table->date('processo_data_solicitacao_execucao')->nullable();

            $table->boolean('processo_despacho_execucao')->default(0);
            $table->date('processo_data_despacho_execucao')->nullable();

            $table->boolean('processo_autorizacao_fornecimento_servico')->default(0);
            $table->date('processo_data_autorizacao_fornecimento_servico')->nullable();

            $table->boolean('processo_encaminhamento_unidade')->default(0);
            $table->date('processo_data_encaminhamento_unidade')->nullable();

            $table->boolean('processo_solicitacao_pagamento')->default(0);
            $table->bigInteger('processo_tipo_documento_id')->unsigned()->nullable();
            $table->string('processo_numero_documento_pagamento', 15)->nullable();
            $table->string('processo_observacao_pagamento')->nullable();
            $table->date('processo_data_solicitacao_pagamento')->nullable();

            $table->boolean('processo_encaminhamento_contabilidade')->default(0);
            $table->date('processo_data_encaminhamento_contabilidade')->nullable();

            $table->string('processo_status', 1)->default(1);
            $table->integer('created_user_id')->nullable();
            $table->integer('updated_user_id')->nullable();
            $table->timestamps();

            $table->foreign('processo_solicitacao_id')->references('solicitacao_id')->on('solicitacoes')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('processo_tipo_documento_id')->references('tipo_documento_id')->on('tipos_documento')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('processo_unidade_orc_id')->references('unidade_orcamentaria_id')->on('unidades_orcamentaria')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('processo_projeto_at_id')->references('projeto_atividade_id')->on('projetos_atividade')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('processo_elemento_desp_id')->references('elemento_despesa_id')->on('elementos_despesa')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('processo_subelemento_desp_id')->references('subelemento_despesa_id')->on('subelementos_despesa')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('processo_programa_id')->references('programa_id')->on('programas')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('processos');
        Schema::dropIfExists('solicitacoes_itens_temp');
        Schema::dropIfExists('solicitacoes_itens');
        Schema::dropIfExists('solicitacoes');
        Schema::dropIfExists('tipos_documento');
        Schema::dropIfExists('licitacoes_itens_temp');
        Schema::dropIfExists('licitacoes_itens');
        Schema::dropIfExists('licitacoes');
        Schema::dropIfExists('modalidades');
        Schema::dropIfExists('fornecedores');
        Schema::dropIfExists('assuntos');
        Schema::dropIfExists('users');
        Schema::dropIfExists('enderecos_entrega');
        Schema::dropIfExists('fontes_recurso');
        Schema::dropIfExists('agrupamentos_assunto');
        Schema::dropIfExists('orgaos');
        Schema::dropIfExists('programas');
        Schema::dropIfExists('subelementos_despesa');
        Schema::dropIfExists('elementos_despesa');
        Schema::dropIfExists('projetos_atividade');
        Schema::dropIfExists('unidades_orcamentaria');
    }
}
