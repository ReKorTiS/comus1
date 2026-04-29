<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->realText(50);
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->realText(),
            'content' => fake()->text(1000),
            'user_id' => rand(2,3),
            'category_id' => rand(1,20),
            'image' => asset('maxresdefault.jpg')
        ];
    }
}