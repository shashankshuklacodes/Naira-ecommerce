<?php
namespace App\Helpers;

use Razorpay\Api\Api;

class RazorGatway
{
    public $key;
    public $secret;

    public function __construct()
    {
        $this->key = config('services.razorpay.key');
        $this->secret = config('services.razorpay.secret');
    }

    public function createOrder($amount)
    {
        $api = new Api($this->key, $this->secret);

        $order = $api->order->create([
            'receipt' => 'order_rcptid_11',
            'amount' => $amount * 100,
            'currency' => 'INR'
        ]);

        return $order;
    }
}
