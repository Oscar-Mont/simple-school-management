<?php

class SchoolMember {

    //variables
    private $id;
    private $name;
    private $lastName;
    private $email;

    //constructor
    public function __construct($id, $name, $lastName, $email){
        $this->id = $id;
        $this->name = $name;
        $this->lastName =$lastName;
        $this->email = $email;
    }

    //getters and setters

    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function getName(){     
        return $this->name;
    }

    public function setName($name){
        $this->name = $name;
    }

    public function getLastName(){
        return $this->lastName;
    }

    public function setLastName($lastName){
        $this->lastName = $lastName;
    }

    public function getEmail(){
        return $this->$email;
    }

    public function setEmail(){
        $this->email = $email;
    }

    //methods
    public function printProfile(){
        echo "------------------------------------\n";
        echo "Id: $this->id \n";
        echo "Name: $this->name \n";
        echo "Last Name: $this->lastName \n";
        echo "Email> $this->email \n";
        echo "-------------------------------------\n";
    }

}