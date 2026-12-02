<?php

class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }
}

class Cart {
    private $items = [];
    public static $totalCarts = 0;

    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    public function getCount() {
        return count($this->items);
    }

    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function printReceipt() {
        echo "Чек." . "<br>";

        foreach ($this->items as $item) {
            echo "- {$item->title}: {$item->price} руб." . "<br>";
        }

        echo "Количество товаров: " . $this->getCount() . "<br>";

        $total = $this->getTotal();

        if ($total > 10000) {
            $discount = $total * 0.05;
            $finalTotal = $total - $discount;
            echo "Скидка 5%: -" . number_format($discount, 2) . " руб." . "<br>";
            echo "Итого к оплате: " . number_format($finalTotal, 2) . " руб." . "<br>";
        } else {
            echo "Итого к оплате: " . number_format($total, 2) . " руб." . "<br>";
        }
        echo "<br>";
    }
}

$p1 = new Product("Террариум", 12000);
$p2 = new Product("Компьютерное кресло", 22000);
$p3 = new Product("Компьютер", 555555);

$myCart = new Cart();

// Добавляем товары
$myCart->addProduct($p1);
$myCart->addProduct($p2);
$myCart->addProduct($p3);

$myCart->printReceipt();

$emptyCart = new Cart();

echo "Всего создано корзин в системе: " . Cart::$totalCarts . "<br>";