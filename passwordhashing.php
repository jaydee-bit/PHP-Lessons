<?php
//password hashing = converting a password into an unreadable string of characters to enhance security

$password = "mysecretpassword";
$hash = password_hash($password, PASSWORD_DEFAULT); // create a hashed password //PASSWORD_DEFAULT = uses the bcrypt algorithm by default
echo "Hashed Password: " . $hash . "<br><br>"; // display the hashed password

if (password_verify("mysecretpassword", $hash)) { // verify the password against the hash
    echo "Password is valid!";
} else {
    echo "Invalid password.";
}
