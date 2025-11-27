<?php

class Product
{
    private $name;
    private $price;
    private $desc;
    private $image;

    public function __construct($name, $price, $desc, $image)
    {
        $this->name = $name ?? "";
        $this->price = $price ?? 0;
        $this->desc = $desc ?? "";
        $this->image = $image ?? "";
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }

    public function setPrice($price)
    {
        $this->price = $price;
    }

    public function getPrice()
    {
        return $this->price;
    }

    public function setDesc($desc)
    {
        $this->desc = $desc;
    }

    public function getDescr()
    {
        return $this->desc;
    }

    public function setImagen($image)
    {
        $this->image = $image;
    }

    public function getImage()
    {
        return $this->image;
    }

    public function toString()
    {
        return "Product " . $this->nombre . " with price " . $this->price . " image url -> " . $this->image . " and description: " . $this->desc;
    }
}
