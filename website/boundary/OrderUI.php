<?php
namespace Alimama\Boundary;

use Alimama\Models\OrderEntity; // Make sure to use the OrderEntity
use Alimama\Models\OrderItemEntity; // Make sure to use the OrderItemEntity

class OrderUI extends BaseUI {
    /**
     * Renders the page to display a list of all orders for the user.
     * @param OrderEntity[] $orders
     */
    public static function viewMyOrders(array $orders) { // Renamed from viewAllOrders
        // This will make the $orders variable available in the orders.php view
        require __DIR__ . '/../views/orders.php';
    }

    /**
     * Displays the details of a specific order.
     * @param OrderEntity $order
     * @param OrderItemEntity[] $orderItems
     */
    public static function viewOrderDetails(object $order, array $orderItems, $cardLast4, $shippingAddress) {
        // This will make $order and $orderItems variables available in the orderdetails.php view
        require __DIR__ . '/../views/orderdetails.php';
    }

    /**
     * Displays the checkout confirmation page.
     */
    public static function showCheckoutConfirmation() {
        include __DIR__ . '/../views/checkout.php';
    }
}