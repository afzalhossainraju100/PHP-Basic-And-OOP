<?php
class Animal {
    public function speak() {
        echo "Some sound\n";
    }
}

class Dog extends Animal {
    public function speak() {
        echo "Bark! Bark!\n";
    }
}
class Cat extends Animal {
    public function speak() {
        echo "Meow!\n";
    }
}
$animals = [new Dog(), new Cat()];
foreach ($animals as $animal) {
    $animal->speak();
}
?>
