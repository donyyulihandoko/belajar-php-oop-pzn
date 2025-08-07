<?php

namespace Data;

require_once "Food.php";

use AnimalFood;
use Food;



abstract class Animal
{
    public string $name;
    abstract public function run($name): void;
    abstract public function eat(AnimalFood $animalFood): void;
}

class Cat extends Animal
{
    public function run($name): void
    {
        echo "Cat $name is Run" . PHP_EOL;
    }

    public function eat(AnimalFood $animalFood): void
    {
        echo "Cat is Eating" . PHP_EOL;
    }
}

class Dog extends Animal
{
    public function run($name): void
    {
        echo "Dog $name is Run" . PHP_EOL;
    }

    public function eat(Food $animalFood): void
    {
        echo "Dog is Eating" . PHP_EOL;
    }
}
