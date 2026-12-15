<?php

namespace App\Http\Controllers;

class CharacterController extends Controller
{
    public function index()
    {
        $characters = [
            ['name' => 'Luke Skywalker', 'affiliation' => 'Jedi', 'species' => 'Human'],
            ['name' => 'Leia Organa', 'affiliation' => 'Rebel', 'species' => 'Human'],
            ['name' => 'Darth Vader', 'affiliation' => 'Sith', 'species' => 'Human'],
            ['name' => 'Yoda', 'affiliation' => 'Jedi', 'species' => 'Onbekend'],
        ];

        return view('characters', [
            'characters' => $characters,
        ]);
    }
}
