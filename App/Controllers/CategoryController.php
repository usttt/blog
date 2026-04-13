<?php

namespace App\Controllers;

use App\Models\Post;
use App\Core\View;

class CategoryController {
    public function show($id) {
        $sort = $_GET['sort'] ?? 'date';
        $page = max(1, $_GET['page'] ?? 1);

        $limit = 2;
        $offset = ($page - 1) * $limit;

        $posts = Post::byCategory($id, $sort, $limit, $offset);
        $total = Post::countByCategory($id);

        $pages = ceil($total / $limit);

        View::render('category', compact('posts', 'pages', 'page'));
    }
}