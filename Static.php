<?php
require_once "Helper/MathHelper.php";


use Helper\MathHelper;

// $helper = new MathHelper();
// echo $helper->name;  
MathHelper::$name = "dony";
echo MathHelper::$name . PHP_EOL;

$result = MathHelper::sum(10, 10, 10, 10, 10);
echo $result;
