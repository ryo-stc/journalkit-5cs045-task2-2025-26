<?php

/**
 * Connect to the database using mysqli and return the connection object.
 * Uses a static variable to ensure the same connection is reused.
 *
 * @return mysqli The database connection object.
 */
function db_connect() {
    static $connection = null;

    if ($connection === null) {
        $config = require __DIR__ . '/../config/config.php';
        try {
            $connection = mysqli_connect($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_name']);
            mysqli_set_charset($connection, 'utf8mb4');
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo "Sorry, the site is unavailable. Please try again later.";
            exit;
        }
    }
    return $connection;
}

function db_all($sql, $params = []) {
}

function db_one($sql, $params) {
}

function db_run($sql, $params) {
}
