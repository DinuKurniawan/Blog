<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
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
        $title = fake()->sentence(6);
        $published = fake()->boolean(80);

        return [
            'user_id' => User::factory(),
            'category_id' => fake()->boolean(70) ? Category::factory() : null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(10, 99999),
            'excerpt' => fake()->text(140),
            'thumbnail_path' => null,
            'content' => fake()->paragraphs(4, true),
            'is_published' => $published,
            'scheduled_at' => $published ? null : now()->addDays(fake()->numberBetween(1, 14)),
            'published_at' => $published ? now()->subDays(fake()->numberBetween(1, 90)) : null,
            'meta_title' => $title,
            'meta_description' => fake()->sentence(18),
            'view_count' => fake()->numberBetween(0, 5000),
        ];
    }
}
