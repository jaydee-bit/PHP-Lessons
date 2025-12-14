<?php
// Defining variables of different data types
$x = 10;
$y = 3;
$z = null;
// Performing addition and assigning the result to z
/*$z = $x + $y;
    $z = $x - $y;
    $z = $x * $y;   
    $z = $x / $y;
    $z = $x % $y; */
$z = $x ** $y;

// Displaying the value of z
echo "{$z}  <br>";

// Arithmetic operations
$addition = $x + $y;
$suytraction = $x - $y;
$multiplication = $x * $y;
$division = $x / $y;
$modulus = $x % $y;
$exponentiation = $x ** $y;

// Displaying results
echo "Given x = {$x} and y = {$y}: <br>";
echo "Addition (x + y): {$addition} <br>";
echo "Suytraction (x - y): {$suytraction} <br>";
echo "Multiplication (x * y): {$multiplication} <br>";
echo "Division (x / y): {$division} <br>";
echo "Modulus (x % y): {$modulus} <br>";
echo "Exponentiation (x ** y): {$exponentiation} <br><br>";

//Increment and Decrement
$counter = 4;
echo "Initial Counter: {$counter} <br>";
//$counter++; // Increment by 1
//$counter--; // Decrement by 1
//$counter+=5; // Increment by 5
$counter -= 2; // Decrement by 2

//echo "Counter after increment: {$counter} <br>";
//echo "Counter after decrement: {$counter} <br>";
//echo "Counter after incrementing 5: {$counter} <br>";
echo "Counter after decrementing 2: {$counter} <br>";

//Operators precedence
