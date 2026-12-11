<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

class Qris extends Payment {

    public function pay() {
        return "Bayar via QRIS";
    }
}