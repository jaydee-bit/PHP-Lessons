<?php
// Defining variables of different data types
$name = "John Doe";
$age = 30;
$height = 5.9;
// Boolean variable
$is_student = false;
$email = "johndoe@gmail.com";
$price = 19.99;
$tax_rate = 7.5;
$quantity = 3;
$food = "Pizza";
// Calculating total price by declaration
$total = $price * $quantity;


echo "Name: {$name} <br>";
// Using curly braces for variable interpolation
echo "Age: {$age}<br>";
echo "Height: {$height} feet<br>";
// Displaying boolean as Yes/No
echo "Is Student:"  . ($is_student ? 'Yes' : 'No') .  "<br>";
echo "Email: {$email}<br>";
echo "You are {$name}, aged {$age}, with a height of {$height} feet. Student status: " . ($is_student ? 'Yes' : 'No') . ". Contact email: {$email}. <br>";
echo "Price: \${$price} <br>"; // \$ to escape the dollar sign
echo "Tax Rate: {$tax_rate}% <br>";
// Calculating total price
echo "You have ordered {$quantity} {$food} with a total price of \${$total} <br>";
echo "hello ninjas <br>";
echo "hello madafaka<br>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1> <?php echo "Hello <br>"; ?> </h1>
    <h2> <?php echo "HI"; ?> </h2>
    <h1> <?php echo "12323"; ?> </h1>
    <h2> <?php echo "abcd"; ?> </h2>
    <h1> <?php echo $name ?></h1>
    <p><?php echo "My name is {$name} and i am {$age} years old" ?></p>
    


</body>

</html>