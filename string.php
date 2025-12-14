<?php
$stringOne = "My name is John,";
$stringTwo = "I am learning PHP";
$stringThree = "I love programming.";

strlen($stringOne); // Get length of string
str_word_count($stringOne); // Get word count
echo strlen($stringOne) . "<br>";
echo str_word_count($stringOne) . "<br>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>String</title>
</head>

<body>
    <h1>String Tuts</h1>
    <h2><?php echo $stringOne . $stringTwo . " and " . $stringThree  ?></h2>
    <h3><?php echo $stringOne[11] ?></h3>

</body>

</html>