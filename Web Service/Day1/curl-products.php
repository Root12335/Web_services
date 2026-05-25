<?php
$curl = curl_init("https://dummyjson.com/products");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);
$products = $data['products'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products using cURL</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <p><a href="guzzle-products.php">View the Guzzle version</a></p>
        <h1>Product Catalog Dashboard</h1>
        <p class="method">Using cURL</p>

        <div class="products">
            <?php foreach ($products as $product) { ?>
                <div class="product">
                    <a href="curl-details.php?id=<?= $product['id'] ?>">
                        <img src="<?= $product['thumbnail'] ?>" alt="<?= $product['title'] ?>">
                    </a>

                    <h2>
                        <a href="curl-details.php?id=<?= $product['id'] ?>"><?= $product['title'] ?></a>
                    </h2>
                    <p><?= $product['description'] ?></p>
                    <p>Price: $<?= $product['price'] ?></p>
                    <p>Rating: <?= $product['rating'] ?></p>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
