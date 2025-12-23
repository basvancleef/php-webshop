<?php

function loadProducts() {
    if(!file_exists('products.json')) {
        return [];
    }

    $json = file_get_contents('products.json');
    return json_decode($json, true) ?: [];
}

function saveProducts($products) {
    file_put_contents('products.json', json_encode($products, JSON_PRETTY_PRINT));
}

function generateId($products) {
    if (empty($products)) return 1;
    $ids = array_column($products, 'id');
    return max($ids) + 1;
}

function validateProduct($data) {
    $errors = [];

    if (empty(trim($data['name']))) {
        $errors[] = "Naam is verplicht.";
    } elseif(strlen(trim($data['name'])) < 2) {
        $errors[] = "Naam moet minimaal 2 tekens bevatten.";
    }

    if (!isset($data['price']) || !is_numeric($data['price'])) {
        $errors[] = "Prijs moet een geldig nummer zijn.";
    }

    if (!isset($data['stock']) || !ctype_digit($data['stock'])) {
        $errors[] = "Voorraad moet een geheel getal zijn.";
    }

    if (empty(trim($data['category']))) {
        $errors[] = "Categorie is verplicht.";
    }

    return $errors;
}

function formatPrice($p) {
    return "€" . number_format((float)$p, 2, ',', '.');
}

function checkStock(int $stock) {
//    if ($stock > 0) {
//        return "<span style='color:green;'>Op voorraad</span>";
//    } else {
//        return "<span style='color:red;'>Ongeldige voorraad</span>";
//    }

    return $stock > 0 ? "Op voorraad ($stock)" : "<span style='color:red;'>Niet op voorraad</span>";
}

function lowStockWarning($stock) {
    return $stock > 0 && $stock < 3 ? "⚠️ Bijna op!" : "";
}

function sortProducts($products, $field) {
    usort($products, function($a, $b) use ($field) {
        return $a[$field] <=> $b[$field];
    });
    return $products;
}

function searchProducts($products, $term) {
    return array_filter($products, function($p) use ($term) {
        return stripos($p['name'], $term) !== false ||
            stripos($p['category'], $term) !== false;
    });
}

function slugify($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    return preg_replace('/-+/', '-', $slug);
}
