<?php

use Data\CatShelter;
use Data\DogShelter;

require_once "data/Animal.php";
require_once "data/AnimalShelter.php";
require_once "data/Food.php";


$catShelter = new CatShelter();
$cat = $catShelter->adopt("Luna");
$cat->eat(new AnimalFood());


$dogShelter = new DogShelter();
$dog = $dogShelter->adopt("Pleki");
$dog->eat(new Food());
