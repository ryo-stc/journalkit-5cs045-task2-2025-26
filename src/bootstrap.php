<?php

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => false, // 'secure' => true would be used in production.
]);
session_start();

// Stops the browser guessing the file types
header("X-Content-Type-Options: nosniff");
// Stops other sites embedding the page in a frame
header("X-Frame-Options: SAMEORIGIN");
// Limits what address information is sent to other sites
header("Referrer-Policy: strict-origin-when-cross-origin");
// Hides PHP version
header_remove('X-Powered-By');
// Only allows content (scripts, styles, images) from this site
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'self'; img-src 'self' data:; form-action 'self'; base-uri 'self'");

require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../src/database.php';
require __DIR__ . '/../src/auth.php';
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader, [
    'autoescape' => 'html',
    'strict_variables' => true,
]);
$twig->addGlobal('base_path', $config['base_path']);
$twig->addGlobal('logged_in', isset($_SESSION['user_id']));
$twig->addGlobal('user_role', $_SESSION['role'] ?? '');

/**
 * Render a Twig template with the given data.
 * @param string $template The name of the Twig template to render.
 * @param array $data An associative array of data to pass to the template.
 */
function render($template, $data = []) {
    global $twig;
    echo $twig->render($template, $data);
}

/**
 * Render a Twig template for a page not found.
 */
function render_404() {
    http_response_code(404);
    render('404.html.twig');
    exit;
}

set_exception_handler(function (\Throwable $exception) use ($twig) {
    error_log(sprintf(
        "Uncaught Exception: %s | File: %s | Line: %d",
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    ));

    http_response_code(500);

    try {
        echo $twig->render('error.html.twig');
    } catch (\Throwable $twigException) {
        error_log("Twig error during 500 rendering: " . $twigException->getMessage());
        echo "<h1>Something went wrong.</h1><p>Please try again later.</p>";
    }

    exit(1);
});