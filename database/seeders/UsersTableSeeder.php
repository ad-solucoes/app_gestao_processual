<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'name' => 'Higo Constantino Santos',
                'email' => 'higo@email.com',
                'contato' => '(82) 99185-3286',
                'password' => bcrypt('123'),
                'is_provisional' => 0,
                'password_provisional' => '123',
                'admin' => 1,
                'orgao_id' => 1
            ],
            [
                'name' => 'Carlos Soares da Silva',
                'email' => 'carlos@email.com',
                'contato' => '(82) 99185-3286',
                'password' => bcrypt('123'),
                'is_provisional' => 0,
                'password_provisional' => '123',
                'orgao_id' => 6
            ],
            [
                'name' => 'Debora da Silva Souza',
                'email' => 'debora@email.com',
                'contato' => '(82) 99185-3286',
                'password' => bcrypt('123'),
                'is_provisional' => 0,
                'password_provisional' => '123',
                'orgao_id' => 7
            ]
        ];

        for ($i=0; $i < count($data); $i++) {
            User::create($data[$i]);
        }
    }
}
