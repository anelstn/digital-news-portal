<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $editor = User::create([
            'name' => 'Editor User',
            'email' => 'editor@example.com',
            'password' => Hash::make('password'),
            'role' => 'editor',
        ]);

        User::create([
            'name' => 'Reader User',
            'email' => 'reader@example.com',
            'password' => Hash::make('password'),
            'role' => 'reader',
        ]);

        News::create([
            'user_id' => $admin->id,
            'topic' => 'Science',
            'author' => 'Mira Stone',
            'published_date' => now()->subDays(2)->toDateString(),
            'reading_time' => 4,
            'categories' => ['Research'],
            'is_featured' => true,
            'allow_comments' => true,
            'status' => 'published',
            'source_locale' => 'en',
            'title_en' => 'New telescope map reveals hidden star nurseries',
            'body_en' => 'Astronomers published a fresh sky map that helps researchers compare young stars across dusty regions. The portal keeps this story available in three languages for international readers.',
            'title_ru' => 'Новая карта телескопа раскрыла скрытые звездные ясли',
            'body_ru' => 'Астрономы опубликовали новую карту неба, которая помогает сравнивать молодые звезды в пылевых областях. Портал показывает эту новость на трех языках для разных читателей.',
            'title_kz' => 'Жаңа телескоп картасы жас жұлдыз аймақтарын көрсетті',
            'body_kz' => 'Астрономдар жас жұлдыздарды зерттеуге көмектесетін жаңа аспан картасын жариялады. Бұл жаңалық порталда үш тілде көрсетіледі.',
            'youtube_url' => 'https://www.youtube.com/watch?v=21X5lGlDOfg',
        ]);

        News::create([
            'user_id' => $editor->id,
            'topic' => 'Sport',
            'author' => 'Daniel Kim',
            'published_date' => now()->subDay()->toDateString(),
            'reading_time' => 3,
            'categories' => ['Match', 'Interview'],
            'is_featured' => false,
            'allow_comments' => true,
            'status' => 'published',
            'source_locale' => 'en',
            'title_en' => 'City runners prepare for spring championship',
            'body_en' => 'Local athletes are training with a new recovery program before the spring championship. Coaches say the main goal is steady performance rather than one dramatic race.',
            'title_ru' => 'Городские бегуны готовятся к весеннему чемпионату',
            'body_ru' => 'Местные спортсмены тренируются по новой программе восстановления перед весенним чемпионатом. Тренеры говорят, что главная цель — стабильный результат.',
            'title_kz' => 'Қала жүгірушілері көктемгі чемпионатқа дайындалуда',
            'body_kz' => 'Жергілікті спортшылар көктемгі чемпионат алдында жаңа қалпына келу бағдарламасымен жаттығуда. Бапкерлер тұрақты нәтиже маңызды дейді.',
        ]);

        News::create([
            'user_id' => $editor->id,
            'topic' => 'Art',
            'author' => 'Aida Karim',
            'published_date' => now()->toDateString(),
            'reading_time' => 5,
            'categories' => ['Gallery'],
            'is_featured' => true,
            'allow_comments' => false,
            'status' => 'published',
            'source_locale' => 'en',
            'title_en' => 'Digital gallery opens student media exhibition',
            'body_en' => 'A new student exhibition combines photography, short video, and interactive posters. The curators focused on works that can travel well across mobile, tablet, and desktop screens.',
            'title_ru' => 'Цифровая галерея открыла студенческую медиа-выставку',
            'body_ru' => 'Новая студенческая выставка объединяет фотографию, короткое видео и интерактивные постеры. Кураторы выбрали работы, которые хорошо смотрятся на разных устройствах.',
            'title_kz' => 'Цифрлық галерея студенттік медиа көрмені ашты',
            'body_kz' => 'Жаңа студенттік көрме фотосурет, қысқа видео және интерактивті постерлерді біріктіреді. Кураторлар әртүрлі құрылғыда жақсы көрінетін жұмыстарды таңдады.',
        ]);
    }
}
