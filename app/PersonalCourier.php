<?php

namespace App;

use App\Interfaces\Courier;

class PersonalCourier implements Courier
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function cancelOrder(String $trackingNumber) {

    }
    public function createOrder(array $data) {

    }
    public function getCities() {

    }
    public function track(string $trackingNumber) {

    }
}
