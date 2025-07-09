<?php
class Student
{
    var $nim;
    var $name;
    var $prodi;
    // var $email;
    // var $addres;

    function __construct(int $nim, string $name, string $prodi)
    {
        $this->nim = $nim;
        $this->name = $name;
        $this->prodi = $prodi;
    }

    function sayHello()
    {
        echo "Hallo $this->name";
    }

    function __destruct()
    {
        echo "Object Student $this->name is destroyed" . PHP_EOL;
    }
}
