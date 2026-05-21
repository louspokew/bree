# Корочки.есть

Проект выполнен по методичке для ДЭ 2026: Laravel, Breeze, Blade, MVC, MySQL.

## Стек

- Laravel 12
- Laravel Breeze
- Blade
- Tailwind CSS
- MySQL
- PHP 8.2
- npm / Vite

## Доступ администратора

```text
Логин: Admin
Пароль: KorokNET
```

## Запуск

```bash
composer install
npm install
npm run build
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Адрес:

```text
http://127.0.0.1:8000
```

## База данных

В `.env` используется база:

```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=korochki_breeze
DB_USERNAME=root
DB_PASSWORD=
```

Перед миграциями нужно создать базу `korochki_breeze`.

## Структура по методичке

```text
app/Models/User.php
app/Models/Course.php
app/Models/CourseRequest.php
app/Models/Review.php

app/Http/Controllers/RequestController.php
app/Http/Controllers/AdminController.php

database/migrations/*create_users_table.php
database/migrations/*create_courses_table.php
database/migrations/*create_course_requests_table.php
database/migrations/*create_reviews_table.php

resources/views/requests/index.blade.php
resources/views/requests/create.blade.php
resources/views/requests/edit.blade.php
resources/views/admin/index.blade.php
```

## Реализовано

- регистрация через Breeze с полями `login`, `fio`, `phone`, `email`, `password`;
- авторизация по логину;
- таблица пользователей `users`;
- таблица курсов `courses`;
- таблица заявок `course_requests`;
- таблица отзывов `reviews`;
- создание, просмотр, редактирование и удаление заявок;
- административная панель `/admin`;
- изменение статуса заявки;
- отзыв после статуса `Обучение завершено`;
- простая адаптивная верстка на Blade.
