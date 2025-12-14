<?php
// indexed array
$names = ["Alice", "Bob", "Charlie", "Diana"];
echo $names[0] . "<br>"; // Outputs: Alice

$names2 = ["Captain", "Vice Captain", "Navigator", "Sniper"];
echo $names2[2] . "<br>"; // Outputs: Navigator

$ages = [14, 15, 16, 17];
$ages[1] = 18; // Modifying the second element
//print_r($ages); //to print all array elements

$ages[] = 19; // Adding a new element at the end
print_r($ages); //to print all array elements

echo count($ages) . "<br>"; // Outputs the number of elements in the array

$names3 = array_merge($names, $names2); // Merging two arrays
print_r($names3) . "<br>"; //to print all array elements

//associative array (key & value pair)
$ninjasOne = [
    "first" => "Naruto",
    "second" => "Sasuke",
    "third" => "Sakura"
];
//echo $ninjasOne["second"] . "<br>"; // Outputs: Sasuke
$ninjasOne["forth"] = "Kakashi"; // Modifying an element adding new key & value pair
print_r($ninjasOne); //to print all array elements


//Multidimensional array
$ninjasTwo = [
    ["Naruto", "Sasuke", "Sakura"],
    ["Kakashi", "Obito", "Rin"],
    ["Minato", "Jiraiya", "Tsunade"]
];
print_r($ninjasTwo); //to print all array elements
print_r($ninjasTwo[1][0]); // Outputs: Kakashi
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array Tuts</title>
</head>


<body>
    <h1><?php echo $ninjasOne["second"]; ?></h1>
</body>

</html>