<?php

abstract class Animal {
    protected $name;

    public function __construct($name) {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce() {
        echo "Меня зовут {$this->name}, и я говорю: " . $this->makeSound() . "<br>";
    }
}

interface Pet {
    public function play();
}

class Dog extends Animal implements Pet {
    public function __construct($name) {
        parent::__construct($name);
    }
    public function makeSound() {
        return "Гав!";
    }
    public function play() {
        echo "{$this->name} радостно виляет хвостом и играет с тапком." . "<br>";
    }
}

class Cat extends Animal implements Pet {
    public function __construct($name) {
        parent::__construct($name);
    }
    public function makeSound() {
        return "Мяу!";
    }
    public function play() {
        echo "{$this->name} почти сгрыз твою тетрадь." . "<br>";
    }
}

class Cow extends Animal {
    public function __construct($name) {
        parent::__construct($name);
    }
    public function makeSound() {
        return "Му-у!";
    }
}

$animals = [
    new Dog("Боря"),
    new Cat("Мурчик"),
    new Cow("Буря")
];

foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<br>";
foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    }
}
?>