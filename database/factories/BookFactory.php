<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . $this->faker->unique()->randomNumber(3),
            'description' => $this->faker->paragraphs(3, true),
            'cover_image' => 'sample-book-cover.jpg',
            'publisher' => $this->faker->company,
            'published_date' => $this->faker->date(),
            'purchase_link' => $this->faker->url,
            'ebook_link' => $this->faker->url,
        ];
    }
}
