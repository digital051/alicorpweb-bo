<?php

namespace Core;

use PDO;
use App\Config;

/**
 * Base model
 *
 * PHP version 7.0
 */
abstract class Model
{

    /**
     * Get the PDO database connection
     *
     * @return mixed
     */
    protected static function getDB()
    {
        static $db = null;

        if ($db === null) {
            // utf8mb4 permite guardar todo Unicode, incluidos emojis y símbolos
            // de cuatro bytes que con "utf8" (utf8mb3) producen error 1366/500.
            $dsn = 'mysql:host=' . Config::DB_HOST . ';port=' . CONFIG[ENVIRONMENT]['database']['port'] . ';dbname=' . Config::DB_NAME . ';charset=utf8mb4';

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci'
            ];

            $db = new PDO($dsn, Config::DB_USER, Config::DB_PASSWORD, $options);
        }

        return $db;
    }
}
