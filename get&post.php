<?php
// GET and POST 
//Both $_GET and $_POST are superglobal arrays in PHP used to collect data from HTML forms and URL parameters.
//$_GET is used to collect data sent via URL parameters (query string) 
//for example: example.com/page.php?name=John&age=30
//$_POST is used to collect data sent via HTTP POST method, typically from form submissions.
//for example: <form method="post" action="page.php">
//$_GET = Data is appended to the URL and visible to everyone.
// NOT SECURE for sensitive data.
// Limited amount of data can be sent (URL length restrictions).
//Bookmarked URLs can be shared.
//GET requests can be cached by browsers.
//Better for a search page
//$_POST = Data is sent packaged in the body of the HTTP request.
//More secure for sensitive data.
//No size limitations on the amount of data sent.
//Cannot be bookmarked or cached.
//Better for login forms or submitting sensitive information.

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    form {
        margin: 20px;
    }
</style>

<body>
    <?php include "header.php"; ?>
    <form action="get&post.php" method="post">
        <label for="username" class="text font-semibold">Username:</label>
        <input type="text" id="username" name="username" class="border "><br><br>
        <label for="password" class="font-semibold">Password:</label>
        <input type="password" id="password" name="password" class="border "><br><br>
        <input type="submit" value="Login" class="bg-blue-500 hover:bg-blue-600 py-2  border border-black  px-5 text-white font-bold rounded-lg ">
    </form>
    <?php
    echo "Username: {$_POST["username"]}<br>";
    echo "Password: {$_POST["password"]}<br>";
    ?>
    <?php include "footer.php"; ?>
</body>

</html>