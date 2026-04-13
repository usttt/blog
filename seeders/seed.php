<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\DB;

$db = DB::connect();

/**
 * Очистка
 */
$db->exec("SET FOREIGN_KEY_CHECKS=0");
$db->exec("TRUNCATE post_category");
$db->exec("TRUNCATE posts");
$db->exec("TRUNCATE categories");
$db->exec("SET FOREIGN_KEY_CHECKS=1");

/**
 * Данные (логичная структура)
 */
$data = [
    [
        'name' => 'PHP',
        'description' => 'Все про PHP',
        'posts' => [
            ['PHP для новичков', 'Основы PHP', 'Контент про PHP...', 'php.png'],
            ['ООП в PHP', 'Классы и объекты', 'Контент про ООП...', 'php.png'],
            ['Типы данных', 'Переменные', 'Контент про типы данных...', 'php.png'],
            ['Работа с PDO', 'База данных', 'Контент про PDO...', 'php.png'],
        ]
    ],
    [
        'name' => 'JavaScript',
        'description' => 'Все про JS',
        'posts' => [
            ['Основы JS', 'Переменные и функции', 'Контент JS...', 'js.png'],
            ['Асинхронность', 'Promise и async/await', 'Контент async...', 'js.png'],
            ['DOM манипуляции', 'Работа с HTML', 'Контент DOM...', 'js.png'],
        ]
    ],
    [
        'name' => 'Laravel',
        'description' => 'Фреймворк Laravel',
        'posts' => [
            ['Laravel старт', 'Установка', 'Контент Laravel...', 'laravel.png'],
            ['Middleware', 'Фильтры запросов', 'Контент middleware...', 'laravel.png'],
            ['Eloquent ORM', 'Работа с БД', 'Контент ORM...', 'laravel.png'],
        ]
    ]
];

/**
 * Вставка
 */
foreach ($data as $category) {

    // категория
    $stmt = $db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute([$category['name'], $category['description']]);

    $categoryId = $db->lastInsertId();

    // посты этой категории
    foreach ($category['posts'] as $post) {

        $stmt = $db->prepare("
            INSERT INTO posts (title, description, content, image)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute($post);

        $postId = $db->lastInsertId();

        // связь
        $stmt = $db->prepare("
            INSERT INTO post_category (post_id, category_id)
            VALUES (?, ?)
        ");
        $stmt->execute([$postId, $categoryId]);
    }
}

echo "Seed выполнен";