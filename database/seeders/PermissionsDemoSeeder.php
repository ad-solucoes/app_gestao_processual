<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionsDemoSeeder extends Seeder
{
    /**
     * Create the initial roles and permissions.
     *
     * @return void
     */
    public function run()
    {
        //Redefinir funções e permissões em cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        //criar permissões

        Permission::create(['name' => 'Listar Unidade Orcamentaria']);
        Permission::create(['name' => 'Adicionar Unidade Orcamentaria']);
        Permission::create(['name' => 'Editar Unidade Orcamentaria']);
        Permission::create(['name' => 'Exibir Unidade Orcamentaria']);
        Permission::create(['name' => 'Deletar Unidade Orcamentaria']);

        Permission::create(['name' => 'Listar Projeto Atividade']);
        Permission::create(['name' => 'Adicionar Projeto Atividade']);
        Permission::create(['name' => 'Editar Projeto Atividade']);
        Permission::create(['name' => 'Exibir Projeto Atividade']);
        Permission::create(['name' => 'Deletar Projeto Atividade']);

        Permission::create(['name' => 'Listar Elemento de Despesa']);
        Permission::create(['name' => 'Adicionar Elemento de Despesa']);
        Permission::create(['name' => 'Editar Elemento de Despesa']);
        Permission::create(['name' => 'Exibir Elemento de Despesa']);
        Permission::create(['name' => 'Deletar Elemento de Despesa']);

        Permission::create(['name' => 'Listar Subelemento de Despesa']);
        Permission::create(['name' => 'Adicionar Subelemento de Despesa']);
        Permission::create(['name' => 'Editar Subelemento de Despesa']);
        Permission::create(['name' => 'Exibir Subelemento de Despesa']);
        Permission::create(['name' => 'Deletar Subelemento de Despesa']);

        Permission::create(['name' => 'Listar Programa']);
        Permission::create(['name' => 'Adicionar Programa']);
        Permission::create(['name' => 'Editar Programa']);
        Permission::create(['name' => 'Exibir Programa']);
        Permission::create(['name' => 'Deletar Programa']);

        Permission::create(['name' => 'Listar Tipo de Documento']);
        Permission::create(['name' => 'Adicionar Tipo de Documento']);
        Permission::create(['name' => 'Editar Tipo de Documento']);
        Permission::create(['name' => 'Exibir Tipo de Documento']);
        Permission::create(['name' => 'Deletar Tipo de Documento']);

        Permission::create(['name' => 'Listar Agrupamento de Assunto']);
        Permission::create(['name' => 'Adicionar Agrupamento de Assunto']);
        Permission::create(['name' => 'Editar Agrupamento de Assunto']);
        Permission::create(['name' => 'Exibir Agrupamento de Assunto']);
        Permission::create(['name' => 'Deletar Agrupamento de Assunto']);

        Permission::create(['name' => 'Listar Assunto']);
        Permission::create(['name' => 'Adicionar Assunto']);
        Permission::create(['name' => 'Editar Assunto']);
        Permission::create(['name' => 'Exibir Assunto']);
        Permission::create(['name' => 'Deletar Assunto']);

        Permission::create(['name' => 'Listar Fonte de Recurso']);
        Permission::create(['name' => 'Adicionar Fonte de Recurso']);
        Permission::create(['name' => 'Editar Fonte de Recurso']);
        Permission::create(['name' => 'Exibir Fonte de Recurso']);
        Permission::create(['name' => 'Deletar Fonte de Recurso']);

        Permission::create(['name' => 'Listar Endereco de Entrega']);
        Permission::create(['name' => 'Adicionar Endereco de Entrega']);
        Permission::create(['name' => 'Editar Endereco de Entrega']);
        Permission::create(['name' => 'Exibir Endereco de Entrega']);
        Permission::create(['name' => 'Deletar Endereco de Entrega']);

        Permission::create(['name' => 'Listar Modalidade']);
        Permission::create(['name' => 'Adicionar Modalidade']);
        Permission::create(['name' => 'Editar Modalidade']);
        Permission::create(['name' => 'Exibir Modalidade']);
        Permission::create(['name' => 'Deletar Modalidade']);

        Permission::create(['name' => 'Listar Orgao']);
        Permission::create(['name' => 'Adicionar Orgao']);
        Permission::create(['name' => 'Editar Orgao']);
        Permission::create(['name' => 'Exibir Orgao']);
        Permission::create(['name' => 'Deletar Orgao']);

        Permission::create(['name' => 'Listar Fornecedor']);
        Permission::create(['name' => 'Adicionar Fornecedor']);
        Permission::create(['name' => 'Editar Fornecedor']);
        Permission::create(['name' => 'Exibir Fornecedor']);
        Permission::create(['name' => 'Deletar Fornecedor']);

        Permission::create(['name' => 'Listar Notificacao']);
        Permission::create(['name' => 'Adicionar Notificacao']);
        Permission::create(['name' => 'Editar Notificacao']);
        Permission::create(['name' => 'Exibir Notificacao']);
        Permission::create(['name' => 'Deletar Notificacao']);

        Permission::create(['name' => 'Listar Permissao']);
        Permission::create(['name' => 'Adicionar Permissao']);
        Permission::create(['name' => 'Editar Permissao']);
        Permission::create(['name' => 'Exibir Permissao']);
        Permission::create(['name' => 'Deletar Permissao']);

        Permission::create(['name' => 'Listar Perfil']);
        Permission::create(['name' => 'Adicionar Perfil']);
        Permission::create(['name' => 'Editar Perfil']);
        Permission::create(['name' => 'Exibir Perfil']);
        Permission::create(['name' => 'Deletar Perfil']);
        Permission::create(['name' => 'Gerenciar Permissao']);

        Permission::create(['name' => 'Listar Usuario']);
        Permission::create(['name' => 'Adicionar Usuario']);
        Permission::create(['name' => 'Editar Usuario']);
        Permission::create(['name' => 'Exibir Usuario']);
        Permission::create(['name' => 'Deletar Usuario']);
        Permission::create(['name' => 'Consultar Usuario']);
        Permission::create(['name' => 'Gerenciar Perfil']);

        Permission::create(['name' => 'Listar Licitacao']);
        Permission::create(['name' => 'Adicionar Licitacao']);
        Permission::create(['name' => 'Editar Licitacao']);
        Permission::create(['name' => 'Exibir Licitacao']);
        Permission::create(['name' => 'Deletar Licitacao']);
        Permission::create(['name' => 'Consultar Licitacao']);

        Permission::create(['name' => 'Listar Item de Licitacao']);
        Permission::create(['name' => 'Adicionar Item de Licitacao']);
        Permission::create(['name' => 'Editar Item de Licitacao']);
        Permission::create(['name' => 'Exibir Item de Licitacao']);
        Permission::create(['name' => 'Deletar Item de Licitacao']);

        Permission::create(['name' => 'Listar Item Temp de Licitacao']);
        Permission::create(['name' => 'Adicionar Item Temp de Licitacao']);
        Permission::create(['name' => 'Editar Item Temp de Licitacao']);
        Permission::create(['name' => 'Exibir Item Temp de Licitacao']);
        Permission::create(['name' => 'Deletar Item Temp de Licitacao']);

        Permission::create(['name' => 'Listar Solicitacao']);
        Permission::create(['name' => 'Adicionar Solicitacao']);
        Permission::create(['name' => 'Editar Solicitacao']);
        Permission::create(['name' => 'Exibir Solicitacao']);
        Permission::create(['name' => 'Deletar Solicitacao']);
        Permission::create(['name' => 'Consultar Solicitacao']);

        Permission::create(['name' => 'Listar Item de Solicitacao']);
        Permission::create(['name' => 'Adicionar Item de Solicitacao']);
        Permission::create(['name' => 'Editar Item de Solicitacao']);
        Permission::create(['name' => 'Exibir Item de Solicitacao']);
        Permission::create(['name' => 'Deletar Item de Solicitacao']);

        Permission::create(['name' => 'Listar Item Temp de Solicitacao']);
        Permission::create(['name' => 'Adicionar Item Temp de Solicitacao']);
        Permission::create(['name' => 'Editar Item Temp de Solicitacao']);
        Permission::create(['name' => 'Exibir Item Temp de Solicitacao']);
        Permission::create(['name' => 'Deletar Item Temp de Solicitacao']);

        Permission::create(['name' => 'Listar Processo']);
        Permission::create(['name' => 'Adicionar Processo']);
        Permission::create(['name' => 'Editar Processo']);
        Permission::create(['name' => 'Exibir Processo']);
        Permission::create(['name' => 'Deletar Processo']);
        Permission::create(['name' => 'Consultar Processo']);

        Permission::create(['name' => 'Exibir Perfil do Usuario']);
        Permission::create(['name' => 'Exibir Mudar Senha']);
        Permission::create(['name' => 'Salvar Mudar Senha']);
        Permission::create(['name' => 'Listar Log de Atividade Usuario']);
        Permission::create(['name' => 'Listar Configuracao']);

        //criar funções e atribuir permissões existentes

        //ADMINISTRADOR
        $role1 = Role::create(['name' => 'Administrador']);

        $role1->givePermissionTo('Listar Unidade Orcamentaria');
        $role1->givePermissionTo('Adicionar Unidade Orcamentaria');
        $role1->givePermissionTo('Editar Unidade Orcamentaria');
        $role1->givePermissionTo('Exibir Unidade Orcamentaria');
        $role1->givePermissionTo('Deletar Unidade Orcamentaria');

        $role1->givePermissionTo('Listar Projeto Atividade');
        $role1->givePermissionTo('Adicionar Projeto Atividade');
        $role1->givePermissionTo('Editar Projeto Atividade');
        $role1->givePermissionTo('Exibir Projeto Atividade');
        $role1->givePermissionTo('Deletar Projeto Atividade');

        $role1->givePermissionTo('Listar Elemento de Despesa');
        $role1->givePermissionTo('Adicionar Elemento de Despesa');
        $role1->givePermissionTo('Editar Elemento de Despesa');
        $role1->givePermissionTo('Exibir Elemento de Despesa');
        $role1->givePermissionTo('Deletar Elemento de Despesa');

        $role1->givePermissionTo('Listar Subelemento de Despesa');
        $role1->givePermissionTo('Adicionar Subelemento de Despesa');
        $role1->givePermissionTo('Editar Subelemento de Despesa');
        $role1->givePermissionTo('Exibir Subelemento de Despesa');
        $role1->givePermissionTo('Deletar Subelemento de Despesa');

        $role1->givePermissionTo('Listar Programa');
        $role1->givePermissionTo('Adicionar Programa');
        $role1->givePermissionTo('Editar Programa');
        $role1->givePermissionTo('Exibir Programa');
        $role1->givePermissionTo('Deletar Programa');
    
        $role1->givePermissionTo('Listar Tipo de Documento');
        $role1->givePermissionTo('Adicionar Tipo de Documento');
        $role1->givePermissionTo('Editar Tipo de Documento');
        $role1->givePermissionTo('Exibir Tipo de Documento');
        $role1->givePermissionTo('Deletar Tipo de Documento');

        $role1->givePermissionTo('Listar Agrupamento de Assunto');
        $role1->givePermissionTo('Adicionar Agrupamento de Assunto');
        $role1->givePermissionTo('Editar Agrupamento de Assunto');
        $role1->givePermissionTo('Exibir Agrupamento de Assunto');
        $role1->givePermissionTo('Deletar Agrupamento de Assunto');

        $role1->givePermissionTo('Listar Assunto');
        $role1->givePermissionTo('Adicionar Assunto');
        $role1->givePermissionTo('Editar Assunto');
        $role1->givePermissionTo('Exibir Assunto');
        $role1->givePermissionTo('Deletar Assunto');

        $role1->givePermissionTo('Listar Fonte de Recurso');
        $role1->givePermissionTo('Adicionar Fonte de Recurso');
        $role1->givePermissionTo('Editar Fonte de Recurso');
        $role1->givePermissionTo('Exibir Fonte de Recurso');
        $role1->givePermissionTo('Deletar Fonte de Recurso');

        $role1->givePermissionTo('Listar Endereco de Entrega');
        $role1->givePermissionTo('Adicionar Endereco de Entrega');
        $role1->givePermissionTo('Editar Endereco de Entrega');
        $role1->givePermissionTo('Exibir Endereco de Entrega');
        $role1->givePermissionTo('Deletar Endereco de Entrega');

        $role1->givePermissionTo('Listar Modalidade');
        $role1->givePermissionTo('Adicionar Modalidade');
        $role1->givePermissionTo('Editar Modalidade');
        $role1->givePermissionTo('Exibir Modalidade');
        $role1->givePermissionTo('Deletar Modalidade');

        $role1->givePermissionTo('Listar Orgao');
        $role1->givePermissionTo('Adicionar Orgao');
        $role1->givePermissionTo('Editar Orgao');
        $role1->givePermissionTo('Exibir Orgao');
        $role1->givePermissionTo('Deletar Orgao');

        $role1->givePermissionTo('Listar Fornecedor');
        $role1->givePermissionTo('Adicionar Fornecedor');
        $role1->givePermissionTo('Editar Fornecedor');
        $role1->givePermissionTo('Exibir Fornecedor');
        $role1->givePermissionTo('Deletar Fornecedor');

        $role1->givePermissionTo('Listar Notificacao');
        $role1->givePermissionTo('Adicionar Notificacao');
        $role1->givePermissionTo('Editar Notificacao');
        $role1->givePermissionTo('Exibir Notificacao');
        $role1->givePermissionTo('Deletar Notificacao');

        $role1->givePermissionTo('Listar Permissao');
        $role1->givePermissionTo('Adicionar Permissao');
        $role1->givePermissionTo('Editar Permissao');
        $role1->givePermissionTo('Exibir Permissao');
        $role1->givePermissionTo('Deletar Permissao');

        $role1->givePermissionTo('Listar Perfil');
        $role1->givePermissionTo('Adicionar Perfil');
        $role1->givePermissionTo('Editar Perfil');
        $role1->givePermissionTo('Exibir Perfil');
        $role1->givePermissionTo('Deletar Perfil');
        $role1->givePermissionTo('Gerenciar Permissao');

        $role1->givePermissionTo('Listar Usuario');
        $role1->givePermissionTo('Adicionar Usuario');
        $role1->givePermissionTo('Editar Usuario');
        $role1->givePermissionTo('Exibir Usuario');
        $role1->givePermissionTo('Deletar Usuario');
        $role1->givePermissionTo('Consultar Usuario');
        $role1->givePermissionTo('Gerenciar Perfil');

        $role1->givePermissionTo('Listar Licitacao');
        $role1->givePermissionTo('Adicionar Licitacao');
        $role1->givePermissionTo('Editar Licitacao');
        $role1->givePermissionTo('Exibir Licitacao');
        $role1->givePermissionTo('Deletar Licitacao');
        $role1->givePermissionTo('Consultar Licitacao');

        $role1->givePermissionTo('Listar Item de Licitacao');
        $role1->givePermissionTo('Adicionar Item de Licitacao');
        $role1->givePermissionTo('Editar Item de Licitacao');
        $role1->givePermissionTo('Exibir Item de Licitacao');
        $role1->givePermissionTo('Deletar Item de Licitacao');

        $role1->givePermissionTo('Listar Item Temp de Licitacao');
        $role1->givePermissionTo('Adicionar Item Temp de Licitacao');
        $role1->givePermissionTo('Editar Item Temp de Licitacao');
        $role1->givePermissionTo('Exibir Item Temp de Licitacao');
        $role1->givePermissionTo('Deletar Item Temp de Licitacao');

        $role1->givePermissionTo('Listar Solicitacao');
        $role1->givePermissionTo('Adicionar Solicitacao');
        $role1->givePermissionTo('Editar Solicitacao');
        $role1->givePermissionTo('Exibir Solicitacao');
        $role1->givePermissionTo('Deletar Solicitacao');
        $role1->givePermissionTo('Consultar Solicitacao');

        $role1->givePermissionTo('Listar Item de Solicitacao');
        $role1->givePermissionTo('Adicionar Item de Solicitacao');
        $role1->givePermissionTo('Editar Item de Solicitacao');
        $role1->givePermissionTo('Exibir Item de Solicitacao');
        $role1->givePermissionTo('Deletar Item de Solicitacao');

        $role1->givePermissionTo('Listar Item Temp de Solicitacao');
        $role1->givePermissionTo('Adicionar Item Temp de Solicitacao');
        $role1->givePermissionTo('Editar Item Temp de Solicitacao');
        $role1->givePermissionTo('Exibir Item Temp de Solicitacao');
        $role1->givePermissionTo('Deletar Item Temp de Solicitacao');

        $role1->givePermissionTo('Listar Processo');
        $role1->givePermissionTo('Adicionar Processo');
        $role1->givePermissionTo('Editar Processo');
        $role1->givePermissionTo('Exibir Processo');
        $role1->givePermissionTo('Deletar Processo');
        $role1->givePermissionTo('Consultar Processo');

        $role1->givePermissionTo('Exibir Perfil do Usuario');
        $role1->givePermissionTo('Exibir Mudar Senha');
        $role1->givePermissionTo('Salvar Mudar Senha');
        $role1->givePermissionTo('Listar Log de Atividade Usuario');
        $role1->givePermissionTo('Listar Configuracao');

        /* UNIDADES REQUISITANTES */
        $role2 = Role::create(['name' => 'Unidade Requisitante']);

        $role2->givePermissionTo('Listar Unidade Orcamentaria');
        $role2->givePermissionTo('Adicionar Unidade Orcamentaria');
        $role2->givePermissionTo('Editar Unidade Orcamentaria');
        $role2->givePermissionTo('Exibir Unidade Orcamentaria');
        $role2->givePermissionTo('Deletar Unidade Orcamentaria');

        $role2->givePermissionTo('Listar Projeto Atividade');
        $role2->givePermissionTo('Adicionar Projeto Atividade');
        $role2->givePermissionTo('Editar Projeto Atividade');
        $role2->givePermissionTo('Exibir Projeto Atividade');
        $role2->givePermissionTo('Deletar Projeto Atividade');

        $role2->givePermissionTo('Listar Elemento de Despesa');
        $role2->givePermissionTo('Adicionar Elemento de Despesa');
        $role2->givePermissionTo('Editar Elemento de Despesa');
        $role2->givePermissionTo('Exibir Elemento de Despesa');
        $role2->givePermissionTo('Deletar Elemento de Despesa');

        $role2->givePermissionTo('Listar Subelemento de Despesa');
        $role2->givePermissionTo('Adicionar Subelemento de Despesa');
        $role2->givePermissionTo('Editar Subelemento de Despesa');
        $role2->givePermissionTo('Exibir Subelemento de Despesa');
        $role2->givePermissionTo('Deletar Subelemento de Despesa');

        $role2->givePermissionTo('Listar Programa');
        $role2->givePermissionTo('Adicionar Programa');
        $role2->givePermissionTo('Editar Programa');
        $role2->givePermissionTo('Exibir Programa');
        $role2->givePermissionTo('Deletar Programa');

        $role2->givePermissionTo('Listar Agrupamento de Assunto');
        $role2->givePermissionTo('Adicionar Agrupamento de Assunto');
        $role2->givePermissionTo('Editar Agrupamento de Assunto');
        $role2->givePermissionTo('Exibir Agrupamento de Assunto');
        $role2->givePermissionTo('Deletar Agrupamento de Assunto');

        $role2->givePermissionTo('Listar Assunto');
        $role2->givePermissionTo('Adicionar Assunto');
        $role2->givePermissionTo('Editar Assunto');
        $role2->givePermissionTo('Exibir Assunto');
        $role2->givePermissionTo('Deletar Assunto');

        $role2->givePermissionTo('Listar Fonte de Recurso');
        $role2->givePermissionTo('Adicionar Fonte de Recurso');
        $role2->givePermissionTo('Editar Fonte de Recurso');
        $role2->givePermissionTo('Exibir Fonte de Recurso');
        $role2->givePermissionTo('Deletar Fonte de Recurso');

        $role2->givePermissionTo('Listar Endereco de Entrega');
        $role2->givePermissionTo('Adicionar Endereco de Entrega');
        $role2->givePermissionTo('Editar Endereco de Entrega');
        $role2->givePermissionTo('Exibir Endereco de Entrega');
        $role2->givePermissionTo('Deletar Endereco de Entrega');

        $role2->givePermissionTo('Listar Fornecedor');
        $role2->givePermissionTo('Adicionar Fornecedor');
        $role2->givePermissionTo('Editar Fornecedor');
        $role2->givePermissionTo('Exibir Fornecedor');
        $role2->givePermissionTo('Deletar Fornecedor');

        $role2->givePermissionTo('Listar Licitacao');
        $role2->givePermissionTo('Exibir Licitacao');
        $role2->givePermissionTo('Consultar Licitacao');

        $role2->givePermissionTo('Listar Solicitacao');
        $role2->givePermissionTo('Adicionar Solicitacao');
        $role2->givePermissionTo('Editar Solicitacao');
        $role2->givePermissionTo('Exibir Solicitacao');
        $role2->givePermissionTo('Deletar Solicitacao');
        $role2->givePermissionTo('Consultar Solicitacao');

        $role2->givePermissionTo('Listar Item de Solicitacao');
        $role2->givePermissionTo('Adicionar Item de Solicitacao');
        $role2->givePermissionTo('Editar Item de Solicitacao');
        $role2->givePermissionTo('Exibir Item de Solicitacao');
        $role2->givePermissionTo('Deletar Item de Solicitacao');

        $role2->givePermissionTo('Listar Item Temp de Solicitacao');
        $role2->givePermissionTo('Adicionar Item Temp de Solicitacao');
        $role2->givePermissionTo('Editar Item Temp de Solicitacao');
        $role2->givePermissionTo('Exibir Item Temp de Solicitacao');
        $role2->givePermissionTo('Deletar Item Temp de Solicitacao');
        
        $role2->givePermissionTo('Exibir Processo');
        $role2->givePermissionTo('Consultar Processo');

        $role2->givePermissionTo('Exibir Perfil do Usuario');
        $role2->givePermissionTo('Exibir Mudar Senha');
        $role2->givePermissionTo('Salvar Mudar Senha');
        $role2->givePermissionTo('Listar Log de Atividade Usuario');
        $role2->givePermissionTo('Listar Configuracao');
        
        $user = new \App\Models\User();
        $user1 = $user->where('id', 1)->first();
        $user1->assignRole($role1);

        $user2 = $user->where('id', 2)->first();
        $user2->assignRole($role2);

        $user3 = $user->where('id', 3)->first();
        $user3->assignRole($role2);
    }
}
