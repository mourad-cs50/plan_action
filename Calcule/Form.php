<?php


abstract class Form {
    abstract public function calculerAire();
}


class Rectangle extends Form {
    protected $largeur;
    protected $hauteur;

    public function __construct($largeur, $hauteur) {
        $this->largeur = $largeur;
        $this->hauteur = $hauteur;
    }

    public function calculerAire() {
        return $this->largeur * $this->hauteur;
    }
}


class Cercle extends Form {
    protected $rayon;

    public function __construct($rayon) {
        $this->rayon = $rayon;
    }

    public function calculerAire() {
        return pi() * $this->rayon * $this->rayon;
    }
}



