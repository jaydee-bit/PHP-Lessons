<?php
// variable scope

//local scope
function myFunction()
{
    $a = 10; //local scope
    echo "The value inside the function is: {$a} <br>";
}
myFunction();

//parameter scope
function myAge($age)
{
    echo "I am {$age} years old. <br>";
}
myAge(20);


//global scope
$name = "Jaydee"; //global variable
function sayHello()
{
    global $name; //accessing global variable inside function
    echo "Hello, " . $name . "! <br>"; //using global variable
}
sayHello(); //calling the function

function sayBye($name)
{
    echo "Goodbye, " . $name . "! <br>"; //using parameter variable
}
sayBye($name); //passing global variable as argument
