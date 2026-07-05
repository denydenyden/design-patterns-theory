<?php
interface Payment
{
    public function pay();
}
class PaypalPayment implements Payment
{
    public function pay()
    {
        echo 'PaypalPayment Works.' . PHP_EOL;;
    }
}
class CardPayment implements Payment
{
    public function pay()
    {
        echo 'CardPayment Works.' . PHP_EOL;
    }
}
abstract class Creator
{
    abstract public function createPayment() : Payment;

    public function handlePayment(int $payment_id, string $username)
    {
        echo "Payment Start." . PHP_EOL;
        $payment = $this->createPayment();
        echo "Payment ID: " . $payment_id . PHP_EOL;
        echo "Username: " . $username . PHP_EOL;
        $payment->pay();
        echo "Write $payment_id : $username to DB" . PHP_EOL;
    }
}
class PaypalPaymentCreator extends Creator
{
    public function createPayment() : Payment
    {
        return new PaypalPayment();
    }
}
class CardPaymentCreator extends Creator
{
    public function createPayment() : Payment
    {
        return new CardPayment();
    }
}


$paymentMethod = 'paypal'; // 'card'
$payment_id = 1;
$username = 'test';
$paymentMethods = [
    'paypal'    =>  PaypalPaymentCreator::class,
    'card'      =>  CardPaymentCreator::class,
];
$paymentMethodCreator = new $paymentMethods[$paymentMethod]();
$paymentMethodCreator->handlePayment($payment_id, $username);