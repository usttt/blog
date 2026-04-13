<?php

namespace App\Core;

use PDO;

class DB {
    private static $instance;

    public static function connect() {
        if (!self::$instance) {
            $config = require __DIR__ . '/../../config/db.php';

            self::$instance = new PDO(
                "mysql:host={$config['host']};dbname={$config['db']};charset=utf8",
                $config['user'],
                $config['pass']
            );

            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        return self::$instance;
    }
}