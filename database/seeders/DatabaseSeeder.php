<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuarios
        $users = User::factory(5)->create();

        // Crear categorías
        $categories = Category::factory(5)->create();

        // Crear tags
        $tags = Tag::factory(10)->create();

        // Crear posts
        Post::factory(20)->create()->each(function ($post) use ($tags, $users) {

            // Asignar tags aleatorios
            $post->tags()->attach(
                $tags->random(rand(1, 3))->pluck('id')->toArray()
            );

            // Crear comentarios
            Comment::factory(rand(2, 5))->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id,
            ]);
        });

        // Usuario administrador
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
    }
}