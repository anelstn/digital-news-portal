<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    public function definition(): array
    {
        $topic = fake()->randomElement(['Science', 'Sport', 'Art']);

        return [
            'user_id' => User::factory(),
            'topic' => $topic,
            'author' => fake()->name(),
            'published_date' => fake()->date(),
            'reading_time' => fake()->numberBetween(2, 10),
            'categories' => [fake()->randomElement(['Research', 'Match', 'Gallery', 'Interview'])],
            'is_featured' => fake()->boolean(30),
            'allow_comments' => fake()->boolean(80),
            'status' => 'published',
            'title_en' => $topic.' update: '.fake()->sentence(5),
            'body_en' => fake()->paragraph(4),
            'title_ru' => $topic.' жаңалық: '.fake()->sentence(5),
            'body_ru' => fake()->paragraph(4),
            'title_kz' => $topic.' жаңалығы: '.fake()->sentence(5),
            'body_kz' => fake()->paragraph(4),
            'youtube_url' => null,
            'local_video_path' => null,
        ];
    }
}
