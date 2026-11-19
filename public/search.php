<?php
require __DIR__ . '/../src/bootstrap.php';
$categories = get_categories();

$keyword = '';
if (isset($_GET['q']) && is_string($_GET['q'])) {
    $keyword = mb_substr(trim($_GET['q']), 0, 100);
}

$category_id = null;
$valid_ids = array_column($categories, 'category_id');
if (isset($_GET['category_id']) && is_string($_GET['category_id'])) {
    $candidate = (int)$_GET['category_id'];
    if (in_array($candidate, $valid_ids, true)) {
        $category_id = $candidate;
    }
}

$vat = null;
if (isset($_GET['vat']) && ($_GET['vat'] === '1' || $_GET['vat'] === '0')) {
    $vat = (int)$_GET['vat'];
}

$results = search_transaction_types($keyword, $category_id, $vat);
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    render('partials/search_results.html.twig', ['results' => $results]);
    exit;
}
render('search.html.twig', ['categories' => $categories, 'results' => $results]);