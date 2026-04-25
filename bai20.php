<?php
trait ProductLogger {
    public function log($msg) {
        echo "[LOG]: " . $msg . "<br>";
    }
}

interface IDiscount {
    public function applyDiscount($percent);
}

interface ITaxable {
    public function getPriceWithTax();
}

abstract class BaseProduct {
    use ProductLogger;

    protected $name;
    protected $quantity;
    public static $totalInventoryValue = 0;

    public function __construct($name, $quantity) {
        if ($quantity < 0) {
            throw new Exception("So luong khong duoc am");
        }

        $this->name = $name;
        $this->quantity = $quantity;

        $this->log("Da tao san pham: " . $this->name);
    }

    abstract public function getTotalValue();

    public static function getTotalInventoryValue() {
        return self::$totalInventoryValue;
    }
}

class Laptop extends BaseProduct implements IDiscount, ITaxable {
    private $price;

    public function __construct($name, $quantity, $price) {
        if ($price < 0) {
            throw new Exception("Gia san pham khong duoc am");
        }

        parent::__construct($name, $quantity);

        $this->price = $price;
        self::$totalInventoryValue += $this->getTotalValue();

        $this->log("Gia tri kho da duoc cap nhat");
    }

    public function applyDiscount($percent) {
        if ($percent < 0 || $percent > 100) {
            throw new Exception("Phan tram giam gia khong hop le");
        }

        $this->price = $this->price - ($this->price * $percent / 100);
        $this->log("Da giam gia " . $percent . "% cho " . $this->name);
    }

    public function getPriceWithTax() {
        return $this->price + ($this->price * 10 / 100);
    }

    public function getTax() {
        return $this->price * 10 / 100;
    }

    public function getTotalValue() {
        return $this->price * $this->quantity;
    }

    public function __toString() {
        return "San pham: " . $this->name .
               "<br>So luong: " . $this->quantity .
               "<br>Gia: " . number_format($this->price, 0, ',', '.') . " VND" .
               "<br>Gia sau thue: " . number_format($this->getPriceWithTax(), 0, ',', '.') . " VND" .
               "<br>Tong gia tri: " . number_format($this->getTotalValue(), 0, ',', '.') . " VND";
    }
}

try {
    $laptop1 = new Laptop("Dell Inspiron", 5, 15000000);
    echo $laptop1 . "<br><br>";

    $laptop1->applyDiscount(10);
    echo "Sau khi giam gia:<br>";
    echo $laptop1 . "<br><br>";

    $laptop2 = new Laptop("MacBook Air", 3, 25000000);
    echo $laptop2 . "<br><br>";

    echo "Tong gia tri tai san trong kho: " .
         number_format(BaseProduct::getTotalInventoryValue(), 0, ',', '.') . " VND";
} catch (Exception $e) {
    echo "Loi: " . $e->getMessage();
}
?>