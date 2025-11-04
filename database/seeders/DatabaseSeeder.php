<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(OrgaosTableSeeder::class);
        // $this->call(AgrupamentosAssuntoTableSeeder::class);
        // $this->call(AssuntosTableSeeder::class);
        // $this->call(FontesRecursoTableSeeder::class);
        // $this->call(EnderecoEntregasTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(PermissionsDemoSeeder::class);
        // $this->call(ModalidadesTableSeeder::class);
        // $this->call(TiposDocumentoTableSeeder::class);
        // $this->call(FornecedoresTableSeeder::class);
        // $this->call(LicitacoesTableSeeder::class);
        // $this->call(SolicitacoesTableSeeder::class);
        // $this->call(SolicitacoesItensTableSeeder::class);
    }
}
