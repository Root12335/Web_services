<?php
$id = $_GET['id'];

$curl = curl_init("https://dummyjson.com/products/" . $id);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
curl_close($curl);

$product = json_decode($response, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Details</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <p><a href="curl-products.php">&larr; Back to Products</a></p>

        <div class="details">
            <img src="<?= $product['thumbnail'] ?>" alt="<?= $product['title'] ?>">

            <div>
                <h1><?= $product['title'] ?></h1>
                <p><?= $product['description'] ?></p>
                <p>Price: $<?= $product['price'] ?></p>
                <p>Discount: <?= $product['discountPercentage'] ?>%</p>
                <p>Rating: <?= $product['rating'] ?>/5</p>
                <p>Stock: <?= $product['stock'] ?></p>
                <p>Brand: <?= $product['brand'] ?? 'Not available' ?></p>
                <p>Category: <?= $product['category'] ?></p>
            </div>
        </div>
    </div>
</body>
</html>
