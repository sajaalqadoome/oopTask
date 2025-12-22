<?php
abstract class payment
{

    protected $amount;

    public function __construct($amount)
    {
        $this->amount=$amount;
    }

abstract public function pay();

   public function getAmount()
    {
        return $this->amount;
    }

}

interface Refunable
{
    public function refund($amount);
}

//paypal
class PayPalpayment extends payment implements Refunable{
    public function pay()
    {
echo "This is using PayPal<br>";
    }
    public function refund($amount)
    {
        echo "Refunded {$amount} USD via PayPal.<br>";
    }
}

//CreditCardPayment
class CreditCardPayment extends payment implements Refunable{
    public function pay()
    {
echo "paid {$this->amount} This is using CreditCardPayment <br>";
    }

     public function refund($amount)
    {
        echo "Refunded {$amount} USD via CreditCardPayment <br>";
    }

}


//CryptoPayment
class CryptoPayment extends payment implements Refunable{
    public function pay()
    {
echo "This is using CryptoPayment";
    }

     public function refund($amount)
    {
        echo "Refunded {$amount} USD in Crypto.<br>";
    }  
}

$payment = [
    new PayPalPayment(100),
    new CreditCardPayment(100),
    new CryptoPayment(100)
];

foreach ($payment as $payments) {
    $payments->pay();
}

?>