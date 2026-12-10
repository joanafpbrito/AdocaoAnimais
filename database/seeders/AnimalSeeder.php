<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Animal;
use App\Models\Shelter;

class AnimalSeeder extends Seeder
{
    public function run(): void
    {
        $patinhas = Shelter::where('name', 'Patinhas e Patudos - Associação dos Amigos dos Animais de Oliveira de Azeméis')->firstOrFail();
        $aanifeira = Shelter::where('name', 'AANIFEIRA - Associação de Animais da Feira')->firstOrFail();
        $caoSemCasa = Shelter::where('name', 'Cão ou Sem Casa')->firstOrFail();
        $resgato = Shelter::where('name', 'Associação RESGATO')->firstOrFail();

        $data = [
            ['Kiara', 'Dog', 'Labrador', 'F', 13, '2018-03-05', 'Very sweet and loves to eat.', true, $patinhas->id],
            ['Milka', 'Dog', 'Not defined', 'F', 10, '2018-01-13', 'Small breed, loves to run and play.', true, $patinhas->id],
            ['Lisa', 'Dog', 'Alaskan Malamute', 'F', 12, '2017-10-27', 'Very calm and gentle. Loves children.', true, $aanifeira->id],
            ['Puskas', 'Dog', 'Not Defined', 'M', 7, '2019-11-16', 'Big babby boy, full of love and energy. Scared of the world', true, $caoSemCasa->id],
            ['Queen', 'Dog', 'German Shepard crossed with Husky', 'F', 15, '2019-02-12', 'Very independent and too smart. Playful and loves hiking and car trips.', true, $caoSemCasa->id],
            ['Cesar', 'Dog', 'Not Defined', 'M', 12, '2022-11-19', 'Sweet old boy. Very grateful.', true, $patinhas->id],
            ['Fausto', 'Cat', 'Not defined', 'M', 1, '2023-06-04', 'Loves to play and cuddle.', true, $resgato->id],
            ['Mike', 'Dog', 'Not Defined', 'M', 9, '2017-12-01', 'Sweet boy, calm and likes to cuddle.', false, $patinhas->id],
            ['Lua', 'Dog', 'Not Defined', 'F', 5, '2016-05-15', 'Very energetic and scared of the world.', false, $patinhas->id],
            ['Tina', 'Dog', 'Not Defined', 'F', 3, '2022-09-22', 'Scared of the world.', false, $patinhas->id],
        ];

        foreach ($data as [$name, $species, $race, $gender, $age, $entry_date, $description, $adopted, $shelter_id]) {
            Animal::where('name', $name)
            ->update(['shelter_id' => $shelter_id]);
        };

        /**
        foreach ($data as [$name, $species, $race, $gender, $age, $entry_date, $description, $adopted, $shelter_id]) {
            Animal::Create([
                'name' => $name,
                'shelter_id' => $shelter_id,
                'species' => $species,
                'race' => $race,
                'gender' => $gender,
                'age' => $age,
                'entry_date' => $entry_date,
                'description' => $description,
                'adopted' => $adopted,
            ]);
        }
        */
    }
}
