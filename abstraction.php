<?php
abstract class Shape {
    abstract public function area();
}
class Circle extends Shape {
    private $radius;
    public function __construct($r) {
        $this->radius = $r;
    }
    public function area() {
        return pi() * $this->radius * $this->radius;
    }
}
$circle = new Circle(5);
echo "Circle Area: " . $circle->area();
?>
