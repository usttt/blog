<?php

namespace App\Controllers;

use App\Models\Post;
use App\Core\View;

class PostController {
    public function show($id) {
        Post::incrementViews($id);

        $post = Post::find($id);
        $similar = Post::similar($id);

        View::render('post', compact('post', 'similar'));
    }
}