<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Animal;

class AnimalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['Kiara', 'Dog', 'Labrador', 'F', 13, '2018-03-05', 'Very sweet and loves to eat.', true],
            ['Milka', 'Dog', 'Not defined', 'F', 10, '2018-01-13', 'Small breed, loves to run and play.', true],
            ['Lisa', 'Dog', 'Alaskan Malamute', 'F', 12, '2017-10-27', 'Very calm and gentle. Loves children.', true],
            ['Puskas', 'Dog', 'Not Defined', 'M', 7, '2019-11-16', 'Big babby boy, full of love and energy. Scared of the world', true],
            ['Queen', 'Dog', 'German Shepard crossed with Husky', 'F', 15, '2019-02-12', 'Very independent and too smart. Playful and loves hiking and car trips.', true],
            ['Cesar', 'Dog', 'Not Defined', 'M', 12, '2022-11-19', 'Sweet old boy. Very grateful.', true],
            ['Fausto', 'Cat', 'Not defined', 'M', 1, '2023-06-04', 'Loves to play and cuddle.', true],
            ['Mike', 'Dog', 'Not Defined', 'M', 9, '2017-12-01', 'Sweet boy, calm and likes to cuddle.', false],
            ['Lua', 'Dog', 'Not Defined', 'F', 5, '2016-05-15', 'Very energetic and scared of the world.', false],
            ['Tina', 'Dog', 'Not Defined', 'F', 3, '2022-09-22', 'Scared of the world.', false],
        ];

        foreach ($data as [$name, $species, $race, $gender, $age, $entry_date, $description, $adopted]) {
            Animal::create([
                'name' => $name,
                'species' => $species,
                'race' => $race,
                'gender' => $gender,
                'age' => $age,
                'entry_date' => $entry_date,
                'description' => $description,
                'adopted' => $adopted,
            ]);
        }
    }
}
