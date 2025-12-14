<?php
//filters for form inputs
// Example form handling
if (isset($_POST["submit"])) {
    if (empty($_POST["email"])) {
        echo "Email is required.<br>";
    } else {
        $email = $_POST["email"];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid email format.<br>";
        } else {
            echo "Email: " . htmlspecialchars($email) . "<br>";
        }
    }
    if (empty($_POST["phone"])) {
        echo "Phone number is required.<br>";
    } else {
        $phone = $_POST["phone"];
        // Remove all characters except digits
        $filtered_phone = preg_replace('/\D/', '', $phone); //filter to digits only
        if (strlen($filtered_phone) < 11) { //simple validation for length
            echo "Invalid phone number.<br>";
        } else {
            echo "Phone: " . htmlspecialchars($filtered_phone) . "<br>";
        }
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
    <form action="filters.php" method="post">
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required><br><br>
        <label for="phone">Phone:</label>
        <input type="text" id="phone" maxlength="11" required name="phone"><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>

</html>