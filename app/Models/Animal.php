<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('animals')]
#[Fillable([
    'name', 'species', 'race', 'gender', 'age',
    'entry_date', 'description', 'adopted', 'shelter_id'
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

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }
   
}
