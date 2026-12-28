<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CustomerBlock\Helper\Data;
use Infrangible\CustomerBlock\Model\OrderChecker;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Address;
use Magento\Sales\Model\Order\Payment;
use PHPUnit\Framework\TestCase;

/**
 * Tests which values of an order are compared with the list.
 */
class OrderCheckerTest extends TestCase
{
    /**
     * Names are not mixed, and each one is compared with the cities of all addresses.
     *
     * @return void
     */
    public function testCustomer(): void
    {
        $compared = [];

        $helper = $this->createStub(Data::class);
        $helper->method('isBlockedCustomer')->willReturnCallback(
            static function (string ...$values) use (&$compared): bool {
                $compared[] = implode(' ', $values);

                return false;
            }
        );

        $billingAddress = $this->createAddress('Jane', 'Doe', 'Berlin');
        $shippingAddress = $this->createAddress('Tom', 'Miller', 'Bonn');

        $order = $this->createOrder([$billingAddress, $shippingAddress], $shippingAddress);

        $this->assertFalse((new OrderChecker($helper, new Variables()))->isBlocked($order));
        $this->assertSame(['Jane Doe Berlin', 'Jane Doe Bonn', 'Tom Miller Berlin', 'Tom Miller Bonn'], $compared);
    }

    /**
     * Orders of virtual products have no shipping address.
     *
     * @return void
     */
    public function testWithoutShippingAddress(): void
    {
        $helper = $this->createMock(Data::class);
        $helper->expects($this->never())->method('isBlockedAddress');

        $order = $this->createOrder([$this->createAddress('Jane', 'Doe', 'Berlin')], null);

        $this->assertFalse((new OrderChecker($helper, new Variables()))->isBlocked($order));
    }

    /**
     * Some countries have no postcodes.
     *
     * @return void
     */
    public function testWithoutPostcode(): void
    {
        $helper = $this->createMock(Data::class);
        $helper->expects($this->once())
            ->method('isBlockedAddress')
            ->with('Main Street', '', '', 'Kowloon')
            ->willReturn(true);

        $address = $this->createAddress('Jane', 'Doe', 'Kowloon');

        $this->assertTrue(
            (new OrderChecker($helper, new Variables()))->isBlocked($this->createOrder([$address], $address))
        );
    }

    /**
     * The PayPal account is part of the payment.
     *
     * @return void
     */
    public function testPaypal(): void
    {
        $helper = $this->createMock(Data::class);
        $helper->expects($this->once())->method('isBlockedPaypalPayerId')->with('ABC')->willReturn(true);

        $order = $this->createOrder([], null, ['paypal_payer_id' => 'ABC']);

        $this->assertTrue((new OrderChecker($helper, new Variables()))->isBlocked($order));
    }

    /**
     * Creates an order of Jane Doe.
     *
     * @param Address[] $addresses
     * @param Address|null $shippingAddress
     * @param string[]|null $additionalInformation
     *
     * @return Order
     */
    private function createOrder(
        array $addresses,
        ?Address $shippingAddress,
        ?array $additionalInformation = null
    ): Order {
        $payment = $this->createStub(Payment::class);
        $payment->method('getAdditionalInformation')->willReturn($additionalInformation);

        $order = $this->createStub(Order::class);
        $order->method('getCustomerFirstname')->willReturn('Jane');
        $order->method('getCustomerLastname')->willReturn('Doe');
        $order->method('getAddresses')->willReturn($addresses);
        $order->method('getShippingAddress')->willReturn($shippingAddress);
        $order->method('getPayment')->willReturn($payment);

        return $order;
    }

    /**
     * Creates an address without a second line and a postcode.
     *
     * @param string $firstname
     * @param string $lastname
     * @param string $city
     *
     * @return Address
     */
    private function createAddress(string $firstname, string $lastname, string $city): Address
    {
        $address = $this->createStub(Address::class);
        $address->method('getFirstname')->willReturn($firstname);
        $address->method('getLastname')->willReturn($lastname);
        $address->method('getCity')->willReturn($city);
        $address->method('getPostcode')->willReturn(null);
        $address->method('getStreetLine')->willReturnMap([[1, 'Main Street'], [2, '']]);

        return $address;
    }
}
