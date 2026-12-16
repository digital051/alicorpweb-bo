<?php

namespace App;

/**
 * Application configuration
 *
 * PHP version 7.0
 */
class Config
{

    /**
     * Database host
     * @var string
     */
    const DB_HOST = CONFIG[ENVIRONMENT]['database']['hostname'];

    /**
     * Database name
     * @var string
     */
    const DB_NAME = CONFIG[ENVIRONMENT]['database']['database'];

    /**
     * Database user
     * @var string
     */
    const DB_USER = CONFIG[ENVIRONMENT]['database']['username'];

    /**
     * Database password
     * @var string
     */
    const DB_PASSWORD = CONFIG[ENVIRONMENT]['database']['password'];

    /**
     * Show or hide error messages on screen
     * @var boolean
     */
    const SHOW_ERRORS = true;
}
