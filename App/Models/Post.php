<?php

namespace App\Models;

use App\Core\DB;
use PDO;

class Post {

    public static function byCategory($catId, $sort, $limit, $offset) {
        $db = DB::connect();

        $order = $sort === 'views' ? 'views DESC' : 'created_at DESC';

        $limit = (int)$limit;
        $offset = (int)$offset;
        $catId = (int)$catId;

        $stmt = $db->prepare("
            SELECT p.*
            FROM posts p
            JOIN post_category pc ON p.id = pc.post_id
            WHERE pc.category_id = ?
            ORDER BY $order
            LIMIT $limit OFFSET $offset
        ");

        $stmt->execute([$catId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function countByCategory($catId) {
        $db = DB::connect();

        $stmt = $db->prepare("
            SELECT COUNT(*) FROM post_category WHERE category_id = ?
        ");
        $stmt->execute([$catId]);

        return $stmt->fetchColumn();
    }

    public static function find($id) {
        $stmt = DB::connect()->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function incrementViews($id) {
        DB::connect()->prepare("
            UPDATE posts SET views = views + 1 WHERE id = ?
        ")->execute([$id]);
    }

    public static function similar($id) {
        return DB::connect()->query("
            SELECT * FROM posts WHERE id != $id ORDER BY RAND() LIMIT 3
        ")->fetchAll(PDO::FETCH_ASSOC);
    }
}