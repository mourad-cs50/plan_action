<?php


class CompteBancaire {
    
  private $sold;

  public function __construct($corruntSold = 0){
    $this->sold = $corruntSold;
  }

  public function depose($mountan){
   if ($mountan > 0) {
     $this->sold += $mountan;
     echo "depose with success : $mountan $ - new mountan : {$this->sold} $\n";
   }
   else {
    echo "depose degit must be positif";
   }
  }

  public function retire($mountan){
   if ($mountan > 0) {
     if ($mountan <= $this->sold) {
        $this->sold -= $mountan ;
        echo "you retire : $mountan $ - new mountan : {$this->sold}\n";
        } else {
            echo "sol not enogh !- your mountan is : {$this->sold}\n";
        }
        }else {
            echo " mountant must be positif.\n";
        }
        }

         public function showSolde() {
        echo "Cureent sold : {$this->sold} $\n";
    }
}