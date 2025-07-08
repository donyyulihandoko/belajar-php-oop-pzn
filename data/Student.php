<?php
class Student
{
    var $nim;
    var $name;
    var $prodi;
    var $email;
    var $addres;

    function __construct($nim, $name, $prodi, $email, $addres)
    {
        $this->nim = $nim;
    }
}
