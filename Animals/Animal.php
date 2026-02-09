<?php

class Animal {

  public function makeNoise(){
    echo "animal sound\n";
  }
  }

  class Dog extends Animal {
     public function makeNoise(){
    echo "woof\n";
  }
  }
  class Cat extends Animal {
     public function makeNoise(){
    echo "Miaw\n";
  }
  }