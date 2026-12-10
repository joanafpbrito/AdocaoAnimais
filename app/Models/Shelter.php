<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('shelters')]
#[Fillable(['name', 'adress', 'zip_code', 'city', 'phone', 'email'])]

class Shelter extends Model
{
    protected function casts(): array
    {
        return [
            'name' => 'string',
            'adress' => 'string',
            'zip_code' => 'string',
            'city' => 'string',
            'phone' => 'string',
            'email' => 'string',
        ];
    }

    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }
}
