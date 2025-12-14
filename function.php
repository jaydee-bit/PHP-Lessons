<?php
//functions
$name = "Jaydee";
// Simple function to greet a user
function greet()
{
    echo "Welcome to PHP Functions! <br>";
}
greet();

// Function with parameters and return value
function sayHello($name)
{
    return "Hello, " . $name . "!";
}
echo sayHello($name);

// Sample products array
$products = [
    ["name" => "Laptop", "price" => 800],
    ["name" => "Smartphone", "price" => 300],
    ["name" => "Headphones", "price" => 50],
    ["name" => "Monitor", "price" => 250],
    ["name" => "Keyboard", "price" => 100],
    ["name" => "Mouse", "price" => 40],
    ["name" => "Tablet", "price" => 400],
    ["name" => "Smartwatch", "price" => 200],
    ["name" => "Camera", "price" => 600],
    ["name" => "Speakers", "price" => 120],
    ["name" => "External Hard Drive", "price" => 180],
    ["name" => "Router", "price" => 90],
    ["name" => "Webcam", "price" => 70],
    ["name" => "Microphone", "price" => 130],
    ["name" => "Projector", "price" => 550],
    ["name" => "Scanner", "price" => 220],
    ["name" => "Graphics Tablet", "price" => 350],
    ["name" => "VR Headset", "price" => 450],
    ["name" => "Gaming Console", "price" => 500],
    ["name" => "Printer", "price" => 150]
];

// Function to format product information
function formatProduct($product)
{
    // Assuming $product is an associative array with 'name' and 'price' keys
    return "Product: " . $product["name"] . "<br> Price: $" . $product["price"];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Functions</title>
</head>

<body>
    <h1>Functions</h1>
    <h2><?php echo sayHello($name) ?></h2>
    <h3>Product List:</h3>
    <ul>
        <?php foreach ($products as $product) : ?>
            <li><?php echo formatProduct($product); ?></li><br>
        <?php endforeach; ?>
    </ul>

</body>

</html>