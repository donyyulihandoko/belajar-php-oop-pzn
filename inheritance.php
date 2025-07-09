<?php
require_once('data/Manager.php');

$manager = new Manager();
$manager->name = "Dony Yuli Handoko";
$manager->sayHello("Joko");

$vp = new VicePresident();
$vp->name = "Dika Aryanto";
$vp->sayHello("Dony");
