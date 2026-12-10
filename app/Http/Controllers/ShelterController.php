<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shelter;
use Illuminate\View\View;

class ShelterController extends Controller
{
    public function index(Request $request): View
    {
        $shelters = Shelter::all();
            
        return view('shelters.index', [ 
            'shelters' => $shelters
        ]);
    }

    public function show(Shelter $shelter):View
    {
        $shelter->load('animals');
        return view('shelters.show', [
            'shelter' => $shelter
        ]);
    }
}
