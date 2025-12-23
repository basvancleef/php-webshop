<?php
include 'helpers.php';

$products = loadProducts();
$id = $_GET['id'] ?? null;

$product = null;
foreach ($products as $p) {
    if ($p['id'] == $id) {
        $product = $p;
        break;
    }
}

if (!$product) {
    die("Product niet gevonden.");
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validateProduct($_POST);

    if (empty($errors)) {
        foreach ($products as &$p) {
            if ($p['id'] == $id) {
                $p['name'] = $_POST['name'];
                $p['price'] = $_POST['price'];
                $p['stock'] = $_POST['stock'];
                $p['category'] = $_POST['category'];
            }
        }
        saveProducts($products);
        $success = "Product succesvol bijgewerkt!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product bewerken</title>
</head>
<body>

<h1>Product bewerken</h1>
<a href="index.php">← Terug</a>

<?php if($success): ?>
    <p style="color:green;"><?= $success ?></p>
<?php endif; ?>

<?php if(!empty($errors)): ?>
    <div style="color:red;">
        <?php foreach($errors as $e): ?>
            <p><?= $e ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST">
    <p>Naam:</p>
    <input type="text" name="name" value="<?= $product['name'] ?>">

    <p>Prijs:</p>
    <input type="text" name="price" value="<?= $product['price'] ?>">

    <p>Voorraad:</p>
    <input type="text" name="stock" value="<?= $product['stock'] ?>">

    <p>Categorie:</p>
    <input type="text" name="category" value="<?= $product['category'] ?>">

    <br><br>
    <button type="submit">Opslaan</button>
</form>

</body>
</html>
