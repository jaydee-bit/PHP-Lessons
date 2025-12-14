<?php
// session example
if (isset($_POST['submit'])) {   // check if form is submitted

    //cookie for gender
    setcookie('gender', htmlspecialchars($_POST['gender']), time() + 86400 * 30); // 86400 = 1 day // set cookie for 30 days
    session_start();   // start the session
    $_SESSION['name'] = htmlspecialchars($_POST['name']); // store the name in session variable

    header('Location: database.php'); // redirect to same page to avoid resubmission
    exit();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session</title>
</head>

<body>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <input type="text" placeholder="Name" name="name">
        <select name="gender" id="">
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select>
        <input type="submit" value="Submit" name="submit">
    </form>

</body>

</html>