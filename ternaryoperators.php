<?php
//ternary operators
/*$score = 30;
if ($score > 40) {
    echo 'High score';
} else {
    echo 'low score :(';
}*/

$score = 50;

//$val = $score > 40 ? "High score" : "Low score :("; //ternary operator // condition ? true : false
//echo $val; // outputs High score
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <p><?php echo $score > 40 ? "High Score!" : "Low Score :("; ?></p> <!-- inline ternary operator -->
                            <!--true part-->  <!--false part-->                             
</body>

</html>