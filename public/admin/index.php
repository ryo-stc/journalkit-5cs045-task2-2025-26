<?php
require __DIR__ . '/../../src/bootstrap.php';
require_login();
$types = get_all_types();
render('admin/index.html.twig', ['types' => $types]);