<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function PHPSTORM_META\map;

class CreateUserAndAddressSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('addresses')->insert([
            'address' => 'Rua dos bobos, n 0'
        ]);

        DB::table('users')->insert([
            "name" => "Renan teste",
            "email" => "renan@teste.com",
            "password" => "1234",
            "address_id" => 1
        ]);

        \App\Models\User::factory(10)->create();

        \App\Models\Address::factory(10)->create();

        \App\Models\Address::factory()->create([
            'address' => 'Rua dos bobos, n 1'
        ]);
    }
}
