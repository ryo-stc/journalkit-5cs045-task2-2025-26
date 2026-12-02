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

/**
 * Get one reviewed transaction type by its slug, with its category name.
 * Returns null if the slug does not exist or the entry is still a draft.
 * 
 * @param string $slug
 * @return array|null
 */
function get_reviewed_type($slug) {
    $sql = "SELECT tt.*, c.name AS category_name
            FROM transaction_type tt
            JOIN category c ON c.category_id = tt.category_id
            WHERE tt.slug = ? AND tt.status = 'reviewed'";
    return db_one($sql, [$slug]);
}

/**
 * Get the lines of one transaction type in order, with account names
 * 
 * @param int $type_id
 * @return array
 */
function get_type_lines($type_id) {
    $sql = "SELECT l.line_order, l.account_id, a.name AS account_name, l.side, l.amount_description, l.condition_note
            FROM transaction_type_line l
            JOIN account a ON a.account_id = l.account_id
            WHERE l.transaction_type_id = ?
            ORDER BY l.line_order";
    return db_all($sql, [$type_id]);
}

/**
 * Get the user by its username, with its password hash.
 * @param string $username
 * @return array|null
 */
function get_user_by_username($username) {
    $sql = "SELECT user_id, username, password_hash, role FROM user WHERE username = ?";
    return db_one($sql, [$username]);
}

/**
 * Get all categories, sorted by name.
 * @return array
 */
function get_categories() {
    $sql = "SELECT category_id, name FROM category ORDER BY name";
    return db_all($sql);
}

/**
 * Get all accounts, sorted by name.
 * @return array
 */
function get_accounts() {
    $sql = "SELECT account_id, name FROM account ORDER BY name";
    return db_all($sql);
}

/**
 * Check if a slug is already used by any transaction type (draft or reviewed).
 * @param string $slug
 * @return bool
 */
function slug_exists($slug) {
    $sql = "SELECT slug FROM transaction_type WHERE slug = ?";
    $row = db_one($sql, [$slug]);
    return $row !== null;
}

/**
 * Create a new transaction type.
 * @param array $type
 * @param array $lines
 * @return int
 */
function create_transaction_type($type, $lines) {
    $connection = db_connect();
    $last_reviewed = ($type['status'] === 'reviewed') ? date('Y-m-d') : null;
    mysqli_begin_transaction($connection);

    try {
        db_run("INSERT INTO transaction_type (title, slug, summary, applies_when, does_not_apply_when, category_id, status, vat_applicable, last_reviewed)
                VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$type['title'], $type['slug'], $type['summary'], $type['applies_when'] === '' ? null : $type['applies_when'], $type['does_not_apply_when'] === '' ? null : $type['does_not_apply_when'], $type['category_id'], $type['status'], $type['vat_applicable'], $last_reviewed]);
        
        $type_id = mysqli_insert_id($connection);

        $line_order = 1;
        foreach ($lines as $line) {
            db_run("INSERT INTO transaction_type_line (transaction_type_id, line_order, account_id, side, amount_description, condition_note)
                    VALUES(?, ?, ?, ?, ?, ?)",
                    [$type_id, $line_order, $line['account'], $line['side'], $line['amount'], $line['condition'] === '' ? null : $line['condition']]);
            $line_order++;
        }

        mysqli_commit($connection);
        return $type_id;
    } catch (Throwable $e) {
        mysqli_rollback($connection);
        throw $e;
    }
}

/**
 * Search reviewed transaction types by keyword, category and VAT (GST), all optional.
 * An empty keyword or a null category or VAT means any.
 * 
 * @param string $keyword
 * @param int|null $category_id
 * @param int|null $vat
 * @return array
 */
function search_transaction_types($keyword, $category_id, $vat) {
    $sql = "SELECT tt.*, c.name AS category_name
            FROM transaction_type tt
            JOIN category c ON c.category_id = tt.category_id
            WHERE tt.status = 'reviewed'";
    $params = [];

    if ($keyword !== '') {
        $sql .= " AND (tt.title LIKE ? OR tt.summary LIKE ?)";
        $params[] = '%' . $keyword . '%';
        $params[] = '%' . $keyword . '%';
    }

    if ($category_id !== null) {
        $sql .= " AND tt.category_id = ?";
        $params[] = $category_id;
    }

    if ($vat !== null) {
        $sql .= " AND tt.vat_applicable = ?";
        $params[] = $vat;
    }

    $sql .= " ORDER BY tt.title";

    return db_all($sql, $params);
}

/**
 * Gets all transaction types, sorted by title.
 * @return array
 */
function get_all_types() {
    $sql = "SELECT tt.transaction_type_id, tt.slug, tt.title, tt.status, c.name AS category_name
            FROM transaction_type tt
            JOIN category c ON c.category_id = tt.category_id
            ORDER BY tt.title";
    return db_all($sql);
}

/**
 * Deletes a transaction type. Its line is removed by ON DELETE CASCADE.
 * @param int $type_id
 * @return int The number of deleted rows
 */
function delete_transaction_type($type_id) {
    return db_run("DELETE FROM transaction_type WHERE transaction_type_id = ?", [$type_id]);
}

/**
 * Get one transaction type by its id, whatever its status is.
 * @param int $type_id
 * @return array|null
 */
function get_type_by_id($type_id) {
    $sql = "SELECT * FROM transaction_type WHERE transaction_type_id = ?";
    return db_one($sql, [$type_id]);   
}

/**
 * Updates a transaction type
 * @param $type_id
 * @param $type
 * @param $lines
 */
function update_transaction_type($type_id, $type, $lines) {
    $connection = db_connect();
    $last_reviewed = ($type['status'] === 'reviewed') ? date('Y-m-d') : null;
    mysqli_begin_transaction($connection);

    try {
        db_run("UPDATE transaction_type
                SET title = ?, summary = ?, applies_when = ?, does_not_apply_when = ?, category_id = ?, status = ?, vat_applicable = ?, last_reviewed = ?
                WHERE transaction_type_id = ?",
                [$type['title'], $type['summary'], $type['applies_when'] === '' ? null : $type['applies_when'], $type['does_not_apply_when'] === '' ? null : $type['does_not_apply_when'], $type['category_id'], $type['status'], $type['vat_applicable'], $last_reviewed, $type_id]);
        db_run("DELETE FROM transaction_type_line WHERE transaction_type_id = ?", [$type_id]);

        $line_order = 1;
        foreach ($lines as $line) {
            db_run("INSERT INTO transaction_type_line (transaction_type_id, line_order, account_id, side, amount_description, condition_note)
                    VALUES(?, ?, ?, ?, ?, ?)",
                    [$type_id, $line_order, $line['account'], $line['side'], $line['amount'], $line['condition'] === '' ? null : $line['condition']]);
            $line_order++;
        }

        mysqli_commit($connection);
    } catch (Throwable $e) {
        mysqli_rollback($connection);
        throw $e;
    }
}