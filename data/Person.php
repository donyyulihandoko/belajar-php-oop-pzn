<?php
class Person
{
    var $name;
    var $addres;
    var $country;

    // function __construct(string $name, string $addres, string $country = "Indonesia")
    // {
    //     $this->name = $name;
    //     $this->addres = $addres;
    //     $this->country = $country;
    // }

    function sayHello(?string $name)
    {
        if (is_null($name)) {
            echo "Hi, My Name is $this->name";
        } else {
            echo "Hallo $name, My Name is $this->name";
        }
    }
}
