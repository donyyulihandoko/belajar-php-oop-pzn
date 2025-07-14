<?php
require_once "data/Employe.php";
$employe1 = new Employe();

$employe1->id = "1";
$employe1->name = "Dony Yuli Handoko";
$employe1->value = 100;

$employe1('Dony', 1, true);
// echo $employe1 . PHP_EOL;
