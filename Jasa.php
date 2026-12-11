<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

class Jasa {

    use Produk;

    public function payment(Payment $payment) {
        return $payment->pay();
    }
}