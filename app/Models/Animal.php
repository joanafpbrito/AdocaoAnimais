<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Table('animals')]
#[Fillable([
    'name', 'species', 'race', 'gender', 'age',
    'entry_date', 'description', 'adopted',
])]
class Animal extends Model
{
    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'adopted' => 'boolean',
        ];
    }
}
