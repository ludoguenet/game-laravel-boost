<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Character>
 */
class CharacterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $classes = config('character_classes');
        $classKey = fake()->randomElement(array_keys($classes));
        $class = $classes[$classKey];

        return [
            'name' => fake()->firstName(),
            'class_key' => $classKey,
            'class_name' => $class['name'],
            'life' => $class['stats']['LIFE'],
            'atk' => $class['stats']['ATK'],
            'def' => $class['stats']['DEF'],
        ];
    }
}
