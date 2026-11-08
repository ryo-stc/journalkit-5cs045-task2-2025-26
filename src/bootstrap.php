<?php

require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../src/database.php';
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader, [
    'autoescape' => 'html',
    'strict_variables' => true,
]);
$twig->addGlobal('base_path', $config['base_path']);

/**
 * Render a Twig template with the given data.
 * @param string $template The name of the Twig template to render.
 * @param array $data An associative array of data to pass to the template.
 */
function render($template, $data = []) {
    global $twig;
    echo $twig->render($template, $data);
}