<?php
require_once "data/Employe.php";

$employe1 = new Employe();
$employe1->id = "1";
$employe1->name = "Dony";
$employe1->value = 100;
$employe1->setSample("XXX");

var_dump($employe1);

$employe2 = clone $employe1;
var_dump($employe2);
