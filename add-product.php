<?php
include 'helpers.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validateProduct($_POST);

    if (empty($errors)) {
        $products = loadProducts();

        $newProduct = [
            "id" => generateId($products),
            "name" => trim($_POST['name']),
            "price" => $_POST['price'],
            "stock" => $_POST['stock'],
            "category" => trim($_POST['category'])
        ];

        $products[] = $newProduct;
        saveProducts($products);

        $success = "Product succesvol toegevoegd!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product toevoegen</title>
</head>
<body>
<h1>Nieuw product toevoegen</h1>

<a href="index.php">← Terug</a>

<?php if(!empty($errors)): ?>
    <div style="color:red;">
        <?php foreach($errors as $e): ?>
            <p><?= $e ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if($success): ?>
    <div style="color:green;">
        <p><?= $success ?></p>
    </div>
<?php endif; ?>

<form method="POST">
    <p>Naam:</p>
    <input type="text" name="name" value="<?= $_POST['name'] ?? '' ?>">

    <p>Prijs:</p>
    <input type="text" name="price" value="<?= $_POST['price'] ?? '' ?>">

    <p>Voorraad:</p>
    <input type="text" name="stock" value="<?= $_POST['stock'] ?? '' ?>">

    <p>Categorie:</p>
    <input type="text" name="category" value="<?= $_POST['category'] ?? '' ?>">

    <br><br>
    <button type="submit">Opslaan</button>
</form>

</body>
</html>
