<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;
use App\Models\Shelter;
use Illuminate\View\View;

class AnimalController extends Controller
{
    public function index(Request $request): View
    {
        $species_type = Animal::distinct()
            ->orderBy('species')
            ->pluck('species');
            
        $species = $request->query('species');
        $animals = Animal::query()
            ->when($species, fn ($query) => $query->where('species', $species))
            ->get();
        return view('animals.index', [ 
            'animals' => $animals, 
            'species_type' => $species_type,
            'species' => $species,
        ]);
    }

    public function show(Animal $animal):View
    {
        $animal->load('shelter');
        return view('animals.show', [
            'animal' => $animal
        ]);
    }
}
