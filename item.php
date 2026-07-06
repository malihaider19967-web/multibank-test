<?php

use interfaces\ItemInterface;
use tax\DigitalTax;
use tax\PhysicalTax;

class Item implements ItemInterface {
    private $name;
    private $price;
    private $type;
    private $description;

    // public function __construct(ItemInterface $item){
    //     $this->name = $item['name'];
    //     $this->price = $item['p']
    // }

    public function getItem(int $id){
        $datasource = file_get_contents("items.json");
        $items = json_decode($datasource);
        foreach($items as $item){
            if($item->id === $id){
                $this->loadItem($item);
                return;
            }
        }
    }

    public function loadItem(array $item){
        $this->name = $item['name'];
        $this->price = $item['price'];
        $this->type = $item['type'];
    }

    public function getfinalPrice()
    {
        if($this->name == null){
            throw new Exception("Item not selected");
        }
        
        // This part has to be changed as the implementation is changed to non static
        $tax = PhysicalTax::getTax();
        if($this->type == 'physical'){
            $tax = DigitalTax::getTax();
        }

        // calculate price after tax
        $taxAmount = $this->price/100 * $tax; 
        $finalPrice = $taxAmount + $this->price;
        
        return $finalPrice;
    }
}