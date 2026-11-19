<?php
require __DIR__ . '/../src/bootstrap.php';
$categories = get_categories();
render('search.html.twig', ['categories' => $categories]);