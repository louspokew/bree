<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'login' => 'Admin',
        ], [
            'fio' => 'Администратор',
            'phone' => '8(000)000-00-00',
            'email' => 'admin@example.local',
            'is_admin' => true,
            'password' => Hash::make('KorokNET'),
        ]);

        $courses = [
            ['title' => 'Основы алгоритмизации и программирования', 'description' => 'Базовые алгоритмы, переменные, условия, циклы и функции.', 'duration' => 72],
            ['title' => 'Основы веб-дизайна', 'description' => 'HTML, CSS, адаптивная верстка и основы интерфейсов.', 'duration' => 54],
            ['title' => 'Основы проектирования баз данных', 'description' => 'Таблицы, связи, ключи, SQL и проектирование ER-структуры.', 'duration' => 48],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(['title' => $course['title']], $course);
        }
    }
}
