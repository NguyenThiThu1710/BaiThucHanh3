<?php
class Math {
    public function __call($name, $args) {
        if ($name == "tong") {
            $sum = 0;
            foreach ($args as $value) {
                $sum += $value;
            }
            return $sum;
        }
    }
}

$m = new Math();

echo $m->tong(1, 2) . "<br>";
echo $m->tong(1, 2, 3, 4);
?>