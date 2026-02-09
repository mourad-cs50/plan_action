<?php


interface PaymentInterface {
    public function pay($montant);
}


class Paypal implements PaymentInterface {
    public function pay($montant) {
        echo "Payment of $montant $ made with Paypal.\n";
    }
}


class Stripe implements PaymentInterface {
    public function pay($montant) {
        echo "Payment of $montant $ made with Stripe.\n";
    }
}


class Virement implements PaymentInterface {
    public function pay($montant) {
        echo "Pyment of $montant $ made with bank transfer.\n";
    }
}

function sale(PaymentInterface $paiement, $montant) {
    $paiement->pay($montant);
}


