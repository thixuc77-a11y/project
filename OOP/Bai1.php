<?php
class Xe {
    public $mau;
    public $TocDo;
    function chay() {
        echo "Xe đang chạy "   . $this->TocDo . "km/h";
         }
    }
    $xe1 = new Xe();
    $xe1->mau = "Đỏ";
    $xe1->TocDo = 100;
    $xe1->chay();
?>