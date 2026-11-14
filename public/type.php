<?php
require __DIR__ . '/../src/bootstrap.php';

// Detail page: shows one reviewed transaction type and its lines.
// Is there a slug, and is it text?
if (!isset($_GET['slug']) || !is_string($_GET['slug'])) {
    render_404();
}
$slug = $_GET['slug'];

// Does it look like one of our slugs?
if (!preg_match('/^[a-z0-9-]{1,80}$/', $slug)) {
    render_404();
}

// Is it in the database? (a reviewed entry)
$type = get_reviewed_type($slug);
if (!$type) {
    render_404();
}

$lines = get_type_lines($type['transaction_type_id']);
render('type.html.twig', ['type' => $type, 'lines' => $lines]);