<?php

namespace Data\Traits;

trait SayHello
{
    public function sayHello(?string $name): void
    {
        if (is_null($name)) {
            echo "Hello" . PHP_EOL;
        } else {
            echo "Halo $name" . PHP_EOL;
        }
    }
}

trait SayGoodBye
{
    public function sayGoodbye(?string $name): void
    {
        if (is_null($name)) {
            echo "Good bye" . PHP_EOL;
        } else {
            echo "GoodBye $name" . PHP_EOL;
        }
    }
}

trait Welcome
{
    public function welcome(?string $name): void
    {
        if (is_null($name)) {
            echo "Welcome" . PHP_EOL;
        } else {
            echo "Welcome $name" . PHP_EOL;
        }
    }
}

trait HasName
{
    public string $name;
}

trait CanRun
{
    public abstract function canRun(): void;
}

trait All
{
    use SayGoodBye, SayHello, Welcome, HasName, CanRun;
}

class Person
{
    use All;

    public function canRun(): void
    {
        echo "$this->name can Run" . PHP_EOL;
    }
}
