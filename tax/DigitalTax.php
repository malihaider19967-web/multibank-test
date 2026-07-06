<?php
namespace tax;

use interfaces\Taxable;

class DigitalTax implements Taxable {
    private $percentage = 10; 
    public function getTax(){
        return $this->percentage;
    }
}