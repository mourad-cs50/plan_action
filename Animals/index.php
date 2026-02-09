<?php

require "Animal.php";
$noise = new Animal();
$dog = new Dog();
$cat = new Cat();

$noise->makeNoise();
$dog->makeNoise();
$cat->makeNoise();