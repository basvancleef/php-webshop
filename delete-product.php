<?php
include 'helpers.php';

$products = loadProducts();
$id = $_GET['id'] ?? null;

$products = array_filter($products, function($p) use ($id) {
    return $p['id'] != $id;
});

saveProducts($products);

header("Location: index.php");
exit;
