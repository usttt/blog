<?php

namespace App\Models;

use App\Core\DB;
use PDO;

class Category {

    public static function withLatestPosts() {
        $db = DB::connect();

        // 1. Получаем категории, у которых есть посты
        $categories = $db->query("
            SELECT DISTINCT c.*
            FROM categories c
            JOIN post_category pc ON c.id = pc.category_id
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        // 2. Для каждой категории достаём 3 последних поста
        foreach ($categories as &$category) {
            $stmt = $db->prepare("
                SELECT p.*
                FROM posts p
                JOIN post_category pc ON p.id = pc.post_id
                WHERE pc.category_id = ?
                ORDER BY p.created_at DESC
                LIMIT 3
            ");

            $stmt->execute([$category['id']]);
            $category['posts'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $categories;
    }

    public static function find($id) {
        $stmt = DB::connect()->prepare("
            SELECT * FROM categories WHERE id = ?
        ");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}