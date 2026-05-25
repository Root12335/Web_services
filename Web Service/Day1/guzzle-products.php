<?php
require __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;

$client = new Client();
$response = $client->get("https://dummyjson.com/products");
$data = json_decode($response->getBody(), true);
$products = $data['products'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products using GuzzleHttp</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <p><a href="curl-products.php">View the cURL version</a></p>
        <h1>Product Catalog Dashboard</h1>
        <p class="method">Using GuzzleHttp</p>

        <div class="products">
            <?php foreach ($products as $product) { ?>
                <div class="product">
                    <a href="guzzle-details.php?id=<?= $product['id'] ?>">
                        <img src="<?= $product['thumbnail'] ?>" alt="<?= $product['title'] ?>">
                    </a>

                    <h2>
                        <a href="guzzle-details.php?id=<?= $product['id'] ?>"><?= $product['title'] ?></a>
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
