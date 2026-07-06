<?php
namespace interfaces;

interface ItemInterface {
    // public function getType();
    // public function getPrice();
    // public function getName();
    public function loadItem(array $item);
    public function getfinalPrice();
}