<?php

require "CompteBancaire.php";
$compte = new CompteBancaire (1000); 
$compte->showSolde();
$compte->depose(500);
$compte->retire(200);
$compte->retire(2000); 
$compte->showSolde();