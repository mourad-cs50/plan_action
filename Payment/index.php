<?php

require "Payment.php";


$paypal = new Paypal();
$stripe = new Stripe();
$bank = new Virement();

sale($paypal, 100);  
sale($stripe, 200);   
sale($virement, 300); 


