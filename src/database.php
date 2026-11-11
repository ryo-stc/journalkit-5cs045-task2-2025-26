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

/**
 * Execute a SQL query and return all results as an associative array.
 *
 * @param string $sql The SQL query to execute.
 * @param array $params The parameters to bind to the query.
 * @return array The result set as an associative array of rows.
 */
function db_all($sql, $params = []) {
    $connection = db_connect();
    $result = mysqli_execute_query($connection, $sql, $params);
    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    return $rows;
}

/**
 * Execute a SQL query and return a single row as an associative array.
 *
 * @param string $sql The SQL query to execute.
 * @param array $params The parameters to bind to the query.
 * @return array|null The result row as an associative array, or null if no row is found.
 */
function db_one($sql, $params = []) {
    $connection = db_connect();
    $result = mysqli_execute_query($connection, $sql, $params);
    $row = mysqli_fetch_assoc($result);
    return $row;
}

/**
 * Execute a SQL query that modifies the database (INSERT, UPDATE, DELETE) and return the number of affected rows.
 *
 * @param string $sql The SQL query to execute.
 * @param array $params The parameters to bind to the query.
 * @return int The number of affected rows.
 */
function db_run($sql, $params = []) {
    $connection = db_connect();
    mysqli_execute_query($connection, $sql, $params);
    $result = mysqli_affected_rows($connection);
    return $result;
}

/**
 * Get the transaction types that visitors may see with status reviewed, sorted by title.
 * 
 * @return array
 */
function get_reviewed_types() {
    $sql = "SELECT tt.slug, tt.title, tt.summary, tt.vat_applicable, c.name AS category_name
            FROM transaction_type tt
            JOIN category c ON c.category_id = tt.category_id
            WHERE tt.status = 'reviewed'
            ORDER BY tt.title";
    return db_all($sql);
}
