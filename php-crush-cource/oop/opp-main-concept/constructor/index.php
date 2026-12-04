<?php

/*
Meaning (simple)
The constructor is a special method. PHP runs it automatically at the moment you write new. Use it to give the object
its required data.
PHP 8 has constructor promotion: write public or private before the parameter and PHP creates the property
for you. Less code.

*/

class Invoice {
  public function __construct( 
  public int $amount, public string $customer 
  ) {
    if($amount <= 0){
      throw new InvalidArgumentException('Amount must be > 0');
    }
  }
  public function getMessage(): string {
    return "Invoice is ready for " . $this->customer . " for " . $this->amount;
  }
}

$inv = new Invoice(110, 'Mobin');

echo $inv->getMessage();
