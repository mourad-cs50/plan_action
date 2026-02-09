<?php



class Voiture {
  
 public $marque;
 public $colour;
 public $vitess;

public function accelerer(){
   $this->vitess +=10;
}

public function  afficherInfos(){
   echo"Marque: $this->marque - vitess: $this->vitess Km\h";
}

}