<?php
namespace Alimama\Boundary;

class ProductUI extends BaseUI {
    public static function viewAllProducts(array $products) {
        include __DIR__ . '/../views/products.php';
    }

    public static function viewProductDetails($product) {
        include __DIR__ . '/../views/productdetails.php';
    }
}