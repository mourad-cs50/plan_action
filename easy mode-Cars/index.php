<?php

require 'Voiture.php';

$voitur = new Voiture();
$voitur->marque = "BMV";
$voitur->colour = "rouge";
$voitur->afficherInfos();
$voitur->accelerer();
$voitur->afficherInfos();