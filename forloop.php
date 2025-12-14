<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>For Loop</title>
</head>

<body>
    <form action="forloop.php" method="post">
        <label for="number">Enter a number:</label>
        <input type="text" id="number" name="counter" required>
        <input type="submit" value="Submit">
    </form>
</body>

</html>


<?php
// for loop = repeats a block of code a specified number of times
$counter = $_POST["counter"];
// Loop from 1 to the value of counter
for ($i = 1; $i <= $counter; $i++) {
    echo $i . "<br>";
}
?>