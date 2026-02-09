<?php

require "Form.php";
$rectangle = new Rectangle(5, 4);
$cercle = new Cercle(3);

echo "Aire du rectangle : " . $rectangle->calculerAire() . "\n";
echo "Aire du cercle : " . $cercle->calculerAire();