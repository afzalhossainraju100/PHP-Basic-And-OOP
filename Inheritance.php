<?php
class Vehicle {
    public function move() {
        echo "This vehicle moves.\n";
    }
}
class Car extends Vehicle {
    public function honk() {
        echo "Car honks: Beep Beep!\n";
    }
}
$car = new Car();
$car->move(); 
$car->honk(); 
?>
