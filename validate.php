<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="validate.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"><br><br>
        <label for="age">Age:</label>
        <input type="text" id="age" name="age"><br><br>
        <label for="email">Email:</label>
        <input type="text" id="email" name="email"><br><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>

</html>
<?php
// validate = to ensure that input data is correct and meets certain criteria before processing or storing it
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $age = $_POST['age'];
    $email = $_POST['email'];

    $errors = []; // array to hold error messages

    // Validate username (should not be empty and should be at least 5 characters)
    if (empty($username) || strlen($username) < 5) {
        $errors[] = "Username must be at least 5 characters long.";
    }

    // Validate age (should be a number between 1 and 120)
    if (!filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 120]])) {
        $errors[] = "Age must be a valid number between 1 and 120.";
    }

    // Validate email (should be a valid email format)
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email must be a valid email address.";
    }

    // Display errors or success message
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    } else {
        echo "Welcome, " . htmlspecialchars($username) . "! Your data is valid.";
    }
}

?>