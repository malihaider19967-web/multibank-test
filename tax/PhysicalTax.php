<?php
namespace tax;

class PhysicalTax {
    private $percentage = 20;
    
    public function getTax(){
        return $this->percentage;
    }
}