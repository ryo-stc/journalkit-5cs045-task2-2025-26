<?php
require __DIR__ . '/../../src/bootstrap.php';
require_login();
$categories = get_categories();
render('admin/create.html.twig', ['categories' => $categories]);