<?php 

namespace App\Core;

class Router {
    public static function dispatch() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if ($uri === '/') {
            (new \App\Controllers\HomeController())->index();
        } elseif (preg_match('#^/category/(\d+)#', $uri, $m)) {
            (new \App\Controllers\CategoryController())->show($m[1]);
        } elseif (preg_match('#^/post/(\d+)#', $uri, $m)) {
            (new \App\Controllers\PostController())->show($m[1]);
        } else {
            echo "404";
        }
    }
    
}