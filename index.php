<?php
include 'helpers.php';

$products = loadProducts();

// Zoekfunctie
if (!empty($_GET['search'])) {
    $products = searchProducts($products, $_GET['search']);
}

// Sorteren
if (!empty($_GET['sort'])) {
    $products = sortProducts($products, $_GET['sort']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Webshop Overzicht</title>
</head>
<body>
<h1>Productoverzicht</h1>

<a href="add-product.php">Nieuw product toevoegen</a>

<form method="GET" style="margin-top:10px;">
    <input type="text" name="search" placeholder="Zoeken..." value="<?= $_GET['search'] ?? '' ?>">
    <button type="submit">Zoek</button>
</form>

<p>
    Sorteren:
    <a href="?sort=name">Naam</a> |
    <a href="?sort=price">Prijs</a>
</p>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Naam</th>
        <th>Prijs</th>
        <th>Voorraad</th>
        <th>Categorie</th>
        <th>Slug</th>
        <th>Acties</th>
    </tr>

    <?php foreach($products as $product): ?>
        <tr>
            <td><?= $product['id'] ?></td>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= formatPrice($product['price']) ?></td>
            <td>
                <?= checkStock($product['stock']) ?>
                <?= lowStockWarning($product['stock']) ?>
            </td>
            <td><?= htmlspecialchars($product['category']) ?></td>
            <td><?= slugify($product['name']) ?></td>
            <td>
                <a href="edit-product.php?id=<?= $product['id'] ?>">Bewerken</a> |
                <a href="delete-product.php?id=<?= $product['id'] ?>">Verwijderen</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
