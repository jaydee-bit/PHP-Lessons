<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="isset&empty.php" method="POST">
        <label for="">Username:</label>
        <input type="text" name="username"><br><br>
        <label for="">Password:</label>
        <input type="password" name="password"><br><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>

</html>

<?php
// isset() = Returns true if a variable is set and is not NULL
// empty() = Returns true if a variable is empty
/*
$username = "Jaydee";

if (isset($username)) { // checks if variable is set
    echo "The username is set.<br>";
} else {
    echo "The username is not set.<br>";
}

if (empty($username)) { // checks if variable is empty
    echo "The username is empty.<br>";
} else {
    echo "The username is not empty.<br>";
}
*/
if (isset($_POST['login'])) { // checks if form is submitted // if login button is clicked
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        echo "Welcome, " . htmlspecialchars($username) . "!";
    } else {
        echo "Please fill in all fields.";
    }
}
?>