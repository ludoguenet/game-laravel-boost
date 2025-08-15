<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use App\Models\Character;

class CharacterController extends Controller
{
    public function index()
    {
        $classes = Config::get('character_classes');

        return view('character.create', [
            'classes' => $classes,
        ]);
    }

    public function store(Request $request)
    {
        $classes = Config::get('character_classes');

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:30'],
            'class' => ['required', 'in:' . implode(',', array_keys($classes))],
        ]);

        $selectedClass = $classes[$validated['class']];

        $character = Character::create([
            'name' => $validated['name'],
            'class_key' => $validated['class'],
            'class_name' => $selectedClass['name'],
            'life' => $selectedClass['stats']['LIFE'],
            'atk' => $selectedClass['stats']['ATK'],
            'def' => $selectedClass['stats']['DEF'],
        ]);

        $total = Character::query()->count();

        return view('character.result', [
            'character' => [
                'name' => $character->name,
                'className' => $character->class_name,
                'stats' => [
                    'LIFE' => $character->life,
                    'ATK' => $character->atk,
                    'DEF' => $character->def,
                ],
            ],
            'total' => $total,
        ]);
    }
}
