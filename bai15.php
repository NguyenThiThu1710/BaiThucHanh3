<?php
class DongVat {
    public function phatAmThanh() {
        echo "Dong vat phat am thanh<br>";
    }
}

class ConCho extends DongVat {
    public function phatAmThanh() {
        echo "Gau gau<br>";
    }
}

class ConMeo extends DongVat {
    public function phatAmThanh() {
        echo "Meo meo<br>";
    }
}

function animalSound(DongVat $animal) {
    $animal->phatAmThanh();
}

$cho = new ConCho();
$meo = new ConMeo();

animalSound($cho);
animalSound($meo);
?>