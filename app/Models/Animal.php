<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('animals')]
#[Fillable([
    'name', 'species', 'race', 'gender', 'age_months',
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

    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'M' ? 'Male' : 'Female';
    }

    public function getAdoptionStatusLabelAttribute(): string
    {
        return $this->adopted
            ? 'Adopted'
            : 'Available for adoption';
    }

    public function getAgeLabelAttribute(): string
    {
        if ($this->age_months === null) {
            return 'Age not specified';
        }

        $years=intdiv($this->age_months, 12);
        $months=$this->age_months % 12;

        if ($years===0) {
            return $months . ($months === 1 ? ' month' : ' months');
        }
        $label = $years . ($years === 1 ? ' year' : ' years');
        return $months ? $label . ' and ' . $months . ($months === 1 ? ' month' : ' months') : $label;
    }

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }
   
}
