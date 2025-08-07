<?php
class Zero
{
    private array $properties = [];

    public function __get($name)
    {
        // echo "Get Property $name" . PHP_EOL;
        // return "Sukses";
        return $this->properties[$name];
    }

    public function __set($name, $value)
    {
        // echo "set Property: $name with value: $value" . PHP_EOL;
        return $this->properties[$name] = $value;
    }

    public function __isset($name)
    {
        return isset($this->properties[$name]);
    }

    public function __unset($name)
    {
        unset($this->properties[$name]);
    }
}

$zero = new Zero();
$zero->firstName = "Dony";
echo $zero->name;
