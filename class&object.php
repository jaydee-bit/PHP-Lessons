<?php
// classes
class User
{
    // properties
    public $name;
    public $email;
    public $password;

    public function __construct($name, $email, $password)
    { // __construct is a special method that runs when an object is created
        //$this->name = "jaydee"; // $this refers to the current object //-> is used to access properties and methods
        //$this->email = "jaydee@123.com";
        //$this->password = "password123";
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    // methods
    public function login()
    {
        echo $this->name . " logged in";
    }
}
/*
$userOne = new User(); // create an object of the User class
echo $userOne->name . '<br>'; // access property
echo $userOne->email . '<br>';
$userOne->login(); // callback method
*/
$userTwo = new User("Jane", "jane@gmail.com", "password456");
echo $userTwo->name . '<br>';
echo $userTwo->email . '<br>';
$userTwo->login();
