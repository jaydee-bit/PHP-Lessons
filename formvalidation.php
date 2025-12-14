<?php
// for form validation
// Example form handling

if (isset($_POST["submit"])) {
    //check if username is empty
    if (empty($_POST["username"])) {
        echo "Username is required.<br>";
    } else {
        echo "Username: " . htmlspecialchars($_POST["username"]) . "<br>";
    }
    //check if age is a number
    if (empty($_POST["age"])) {
        echo "Age is required.<br>";
    } elseif (!is_numeric($_POST["age"])) { //check if age is numeric
        echo "Age must be a number.<br>";
    } else {
        echo "Age: " . htmlspecialchars($_POST["age"]) . "<br>";
    }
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
    <form action="formvalidation.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"><br><br>
        <label for="age">Age:</label>
        <input type="text" id="age" name="age"><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>

</html>