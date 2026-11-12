<?php
require __DIR__ . '/../src/bootstrap.php';
$types = get_reviewed_types();
render('types.html.twig', ['types' => $types]);