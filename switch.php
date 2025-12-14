<?php
//switch statement example
$grade = 'F';

switch ($grade) {
    case 'A':
        echo "Excellent!";
        break;
    case 'B':
        echo "Well done!";
        break;
    case 'C':
        echo "Good job!";
        break;
    case 'D':
        echo "You passed.";
        break;
    case 'F':
        echo "Better luck next time.";
        break;
    default:
        echo "Invalid grade.";
}
