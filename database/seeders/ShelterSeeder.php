<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Shelter;

class ShelterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shelters = [
            ['Ani São-João', 'Avenida de Casaldelo, s/n','3700-079','São João da Madeira','911135448','aanimaissjm@gmail.com'],
            ['AANIFEIRA - Associação de Animais da Feira','Travessa das Bocas, Zona Industrial de Mosteirô','4520-409','Santa Maria da Feira','256106323','aanifeira@aanifeira.pt'],
            ['Cão ou Sem Casa','Avenida Doutor Francisco Sá Carneiro, 43', '0000-000' ,'Santa Maria da Feira', null,'caoousemcasa@hotmail.com'],
            ['Associação RESGATO','Travessa do Serro, 30', '0000-000','Oliveira de Azeméis',null,null],
            ['Patinhas e Patudos - Associação dos Amigos dos Animais de Oliveira de Azeméis','Caminho do Paço Velho, s/n','3720-161','Oliveira de Azeméis','911780750','associacaopatinhasepatudos@gmail.com'],
        ];

        foreach ($shelters as [$name, $address, $zip_code, $city, $phone, $email]) {
            Shelter::create([
                'name' => $name,
                'address' => $address,
                'zip_code' => $zip_code,
                'city' => $city,
                'phone' => $phone,
                'email' => $email, 
            ]);
        }
    }
}
