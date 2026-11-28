<?php
class Fruit
{
  public $name;
  public $color;
  public $price;

  function set_name($name)
  {
    $this->name = $name;
  }

  function get_name()
  {
    return $this->name;
  }

  function set_color($color)
  {
    $this->color = $color;
  }

  function get_color()
  {
    return $this->color;
  }

  function set_price($price){
    $this->price = $price;
  }
  function get_price()

  {
    return $this->price;
  }
}

$apple = new Fruit();
$apple->set_name('Apple');
$apple->set_color('Red');
$apple->set_price(20);
echo "Name: " . $apple->get_name();
echo "<br>";
echo "Color: " . $apple->get_color();
echo "<br>";
echo "Price: " . $apple->get_price();
echo "<br>";

$orange = new Fruit();
$orange->set_name('Orange');
$orange->set_color('Orange');
$orange->set_price(10);
echo "Name:" . $orange->get_name();
var_dump($orange instanceof Fruit);
var_dump($asdasd instanceof Fruit);
var_dump($orange instanceof asdasd);



?>