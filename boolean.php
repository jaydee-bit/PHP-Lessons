<?php
//comparison booleans (true/false)
echo true . "<br> <br>"; // "1"
echo false; // ""
/*
//number comparison
echo 5 > 10; // false
echo 5 < 10; // true
echo 5 == 10; // false
echo 5 != 10; // true

//string comparison
echo "apple" == "apple"; // true
echo "apple" != "banana"; // true
echo "apple" > "Apple"; // true
echo "apple" < "banana"; // true
*/
//loose vs strict comparison
echo 5 == "5"; // true (loose comparison)
echo 5 === "5"; // false (strict comparison)