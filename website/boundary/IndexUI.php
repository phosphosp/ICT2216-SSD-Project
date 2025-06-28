<?php
namespace Alimama\Boundary;

class IndexUI extends BaseUI {
    public static function viewProducts(array $products, array $productsNew) {
        include __DIR__ . '/../views/index.php';
    }
}