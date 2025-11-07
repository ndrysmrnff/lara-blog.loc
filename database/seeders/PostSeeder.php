<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ПРОСТО получаем первого пользователя (он уже создан в DatabaseSeeder)
        $user = User::first();

        // Создаем тестовые статьи
        $posts = [
            [
                'title' => 'Первая статья в нашем блоге!',
                'content' => 'Это содержимое нашей первой статьи. Здесь мы рассказываем о том, как начать работать с Laravel и создавать amazing веб-приложения. Laravel делает разработку удовольствием!',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Изучение миграций в Laravel',
                'content' => 'Миграции - это мощный инструмент для управления структурой базы данных. Они позволяют версионировать изменения БД и легко работать в команде. В этой статье мы рассмотрим основы создания и использования миграций.',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Eloquent ORM: Магия работы с базой данных',
                'content' => 'Eloquent ORM предоставляет красивый и простой способ взаимодействия с базой данных. Активная запись позволяет работать с данными как с обычными объектами PHP. Узнайте, как использовать всю мощь Eloquent в ваших проектах!',
                'user_id' => $user->id,
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }

        $this->command->info('Создано ' . count($posts) . ' тестовых статей');
    }
}