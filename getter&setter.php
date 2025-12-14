<?php
// defining a class with getter and setter methods

class User
{
    // properties
    public $name;
    public $email;
    public $password;

    public function __construct($name, $email, $password)
    { // __construct is a special method that runs when an object is created
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    // methods
    public function login()
    {
        echo $this->name . " logged in";
    }

    // getter for name
    public function getName()
    {
        return $this->name;
    }
    // setter for name
    public function setName($name)
    {
        if (is_string($name) && strlen($name) > 1) { // simple validation
            $this->name = $name;
            return "name has been updated to " . $this->name;
        } else {
            return "Invalid name format";
        }
    }
}

$userTwo = new User("Jane", "jane@gmail.com", "password456");
echo $userTwo->getName() . '<br>'; // using getter to access email
echo $userTwo->setName("Jaydee") . '<br>'; // using setter to update name
