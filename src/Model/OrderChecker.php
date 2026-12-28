<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Model;

use FeWeDev\Base\Variables;
use Infrangible\CustomerBlock\Helper\Data;
use Magento\Sales\Model\Order;

/**
 * Checks whether an order was placed by a blocked customer.
 */
class OrderChecker
{
    /**
     * @param Data $helper
     * @param Variables $variables
     */
    public function __construct(protected Data $helper, protected Variables $variables)
    {
    }

    /**
     * Returns whether the order matches an entry of the list.
     *
     * @param Order $order
     *
     * @return bool
     */
    public function isBlocked(Order $order): bool
    {
        return $this->helper->isBlockedEmail($this->getText($order->getCustomerEmail())) ||
            $this->isBlockedByAddress($order) ||
            $this->isBlockedByCustomer($order) ||
            $this->isBlockedByPaypalPayerId($order);
    }

    /**
     * Compares the shipping address. Orders of virtual products do not have one.
     *
     * @param Order $order
     *
     * @return bool
     */
    private function isBlockedByAddress(Order $order): bool
    {
        $address = $order->getShippingAddress();

        return $address !== null &&
            $this->helper->isBlockedAddress(
                $this->getText($address->getStreetLine(1)),
                $this->getText($address->getStreetLine(2)),
                $this->getText($address->getPostcode()),
                $this->getText($address->getCity())
            );
    }

    /**
     * Compares the names of the customer and in the addresses, each with the cities of all addresses.
     *
     * @param Order $order
     *
     * @return bool
     */
    private function isBlockedByCustomer(Order $order): bool
    {
        $names = [[$this->getText($order->getCustomerFirstname()), $this->getText($order->getCustomerLastname())]];
        $cities = [];

        foreach ($order->getAddresses() as $address) {
            $names[] = [$this->getText($address->getFirstname()), $this->getText($address->getLastname())];
            $cities[] = $this->getText($address->getCity());
        }

        foreach (array_unique($names, SORT_REGULAR) as [$firstname, $lastname]) {
            foreach (array_unique($cities) as $city) {
                if ($this->helper->isBlockedCustomer($firstname, $lastname, $city)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Compares the PayPal account.
     *
     * @param Order $order
     *
     * @return bool
     */
    private function isBlockedByPaypalPayerId(Order $order): bool
    {
        $additionalInformation = $order->getPayment()?->getAdditionalInformation();

        return is_array($additionalInformation) &&
            $this->helper->isBlockedPaypalPayerId($this->getText($additionalInformation['paypal_payer_id'] ?? null));
    }

    /**
     * Returns a value of the order as text; all of them can be missing.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function getText(mixed $value): string
    {
        return $this->variables->stringValueOrDefault($value);
    }
}
