<?php
require_once "data/SayHello.php";

use Data\Traits\{SayHello, Welcome, SayGoodBye, Person};

$person = new Person();
$person->sayGoodbye("joko");
$person->welcome("");

$person->name = "Dony Yuli Handoko";
$person->canRun();
// var_dump($person);
