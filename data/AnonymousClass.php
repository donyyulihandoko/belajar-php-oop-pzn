<?php
interface Product
{
    public function getNameProduct(): void;
}

$product1 = new class("Rokok") implements Product {
    public string $name;
    public function __construct(string $name)
    {
        $this->name = $name;
    }
    function getNameProduct(): void
    {
        echo "product1 : $this->name";
    }
};

$product1->getNameProduct();
