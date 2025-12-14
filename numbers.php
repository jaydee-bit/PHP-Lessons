<?php
$radius = 25;
$pi = 3.14;

echo "Radius: {$radius} <br>";
echo "Pi: {$pi} <br>";
echo $pi * $radius ** 2 . "<br>"; // Area of circle formula: πr²
echo 2 * (4 + 9) / 3 . "<br>"; // Example of arithmetic operations

echo floor($pi) . "<br>"; // Rounds down to nearest integer
echo ceil($pi) . "<br>";  // Rounds up to nearest integer
echo pi();

$area = $pi * ($radius ** 2); // Area of circle formula: πr²
$circumference = 2 * $pi * $radius; // Circumference formula: 2πr
echo "<br>Area: {$area} <br>";
echo "Circumference: {$circumference} <br>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>