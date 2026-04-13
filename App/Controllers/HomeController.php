<?php

namespace App\Controllers;

use App\Models\Category;
use App\Core\View;

class HomeController {
    public function index() {
        $categories = Category::withLatestPosts();
        View::render('home', compact('categories'));
    }
}