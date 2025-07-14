<?php
require_once "data/Employe.php";

$employe = new Employe();
$employe->id = "1";
$employe->name = "Dony Yuli Handoko";
$employe->value = 100;
$employe->setSample("Sample");

var_dump($employe);
