<?php
//conditional statements
/*
$price = 20;

if ($price > 30) {
    echo "The price is met";
} elseif ($price >= 20 && $price <= 30) {
    echo "The price is between 20 and 30";
} else {
    echo "The price is not met";
}
*/
$products = [
    ["name" => "Laptop", "price" => 800],
    ["name" => "Phone", "price" => 500],
    ["name" => "Tablet", "price" => 300],
    ["name" => "Monitor", "price" => 200],
    ["name" => "Keyboard", "price" => 100],
    ["name" => "Mouse", "price" => 50],
    ["name" => "Printer", "price" => 150]
];
// Check product prices and categorize them
foreach ($products as $product) {
    /*    if ($product["price"] > 500) {
        echo $product["name"] . " is expensive.<br>";
    } elseif ($product["price"] >= 200 && $product["price"] <= 500) {
        echo $product["name"] . " is moderately priced.<br>";
    } else {
        echo $product["name"] . " is cheap.<br>";
    } 
    // Using switch statement for categorization    
    switch (true) {
        case ($product["price"] > 500):
            echo $product["name"] . " is expensive.<br>";
            break;
        case ($product["price"] >= 200 && $product["price"] <= 500):
            echo $product["name"] . " is moderately priced.<br>";
            break;
        default:
            echo $product["name"] . " is cheap.<br>";
            break;
    }*/
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Conditional Statements in PHP</h1>
    <div>
        <ul>
            <?php foreach ($products as $product) {
                switch (true) {
                    case ($product["price"] > 500): ?>
                        <li><?php echo $product["name"] . " is expensive." ?></li>
                    <?php
                        break;
                    case ($product["price"] >= 200 && $product["price"] <= 500): ?>
                        <li><?php echo $product["name"] . " is moderately priced." ?></li>
                    <?php
                        break;
                    default: ?>
                        <li><?php echo $product["name"] . " is cheap." ?></li>
            <?php
                        break;
                }
            } ?>
        </ul>
    </div>
</body>

</html>