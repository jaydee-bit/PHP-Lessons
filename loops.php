<?php
//loops in PHP
$ninjas = ["Naruto", "Sasuke", "Sakura", "Kakashi <br>"];

for ($i = 0; $i < count($ninjas); $i++) {
    echo $ninjas[$i] . "<br>";
} // Outputs each ninja name

foreach ($ninjas as $ninja) { //this is simpler way to loop through array
    echo $ninja . "<br>";
} // Outputs each ninja name

$products = [
    ["name" => "Laptop", "price" => 800],
    ["name" => "Phone", "price" => 500],
    ["name" => "Tablet", "price" => 300],
    ["name" => "Monitor", "price" => 200],
    ["name" => "Keyboard", "price" => 100],
    ["name" => "Mouse", "price" => 50],
    ["name" => "Printer", "price" => 150]
];

//foreach loop to display product details
foreach ($products as $product) {
    echo "Product: " . $product["name"] . " - Price: $" . $product["price"] . "<br>";
    // Outputs each product's name and price
}

//while loop
$i = 0;
while ($i < count($products)) {
    echo "Product: " . $products[$i]["name"] . " - Price: $" . $products[$i]["price"] . "<br>";
    $i++;
} // Outputs each product's name and price
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loops</title>
    <link rel="stylesheet" href="./src/output.css">
</head>

<style>
    ul {
        padding-top: 10px;
        padding-bottom: 10px;
        background-color: gold;
        border-radius: 5px;

    }
</style>

<body>
    <h1>Products</h1>
    <ul class="bg-gray-50 border">
        <?php foreach ($products as $product) { ?>
            <h2><?php echo $product["name"]; ?></h2>
            <p style="font-weight:bold;">Price: $<?php echo $product["price"]; ?></p>
        <?php } ?>
    </ul>

</body>

</html>