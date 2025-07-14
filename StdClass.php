<?php
// konversi array menjadi object

$array = [
    "firstName" => "Dony",
    "middleName" => "Yuli",
    "lastName" => "Handoko"
];

$object = (object) $array;
var_dump($object);

$arrayLagi = (array) $object;
var_dump($arrayLagi);

require_once 'data/Person2.php';
$person = new Person2("Eko", "Yuli", "Handoko");

$arrayPerson = (array) $person;

var_dump($arrayPerson);
