<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

class VirtualAccount extends Payment {

    public function pay() {
        return "Bayar via Virtual Account";
    }
}