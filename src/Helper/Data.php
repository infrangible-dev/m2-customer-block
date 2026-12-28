<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Helper;

use Infrangible\CustomerBlock\Model\ResourceModel\Criteria\CollectionFactory;

/**
 * Compares values with the list of blocked customers. Upper and lower case do not matter.
 */
class Data
{
    /**
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(protected CollectionFactory $collectionFactory)
    {
    }

    /**
     * Returns whether the email address is blocked.
     *
     * @param string $email
     *
     * @return bool
     */
    public function isBlockedEmail(string $email): bool
    {
        return trim($email) !== '' && $this->hasEntry(['email' => $email]);
    }

    /**
     * Returns whether a person in a city is blocked.
     *
     * @param string $firstname
     * @param string $lastname
     * @param string $city
     *
     * @return bool
     */
    public function isBlockedCustomer(string $firstname, string $lastname, string $city): bool
    {
        return trim($firstname) !== '' &&
            trim($lastname) !== '' &&
            trim($city) !== '' &&
            $this->hasEntry(['firstname' => $firstname, 'lastname' => $lastname, 'city' => $city]);
    }

    /**
     * Returns whether an address is blocked.
     *
     * The second line and the postcode can be empty, but then they have to be empty in the entry, too.
     *
     * @param string $street1
     * @param string $street2
     * @param string $postcode
     * @param string $city
     *
     * @return bool
     */
    public function isBlockedAddress(string $street1, string $street2, string $postcode, string $city): bool
    {
        return trim($street1) !== '' &&
            trim($city) !== '' &&
            $this->hasEntry(
                ['street_1' => $street1, 'street_2' => $street2, 'postcode' => $postcode, 'city' => $city]
            );
    }

    /**
     * Returns whether a PayPal account is blocked.
     *
     * @param string $payerId
     *
     * @return bool
     */
    public function isBlockedPaypalPayerId(string $payerId): bool
    {
        return trim($payerId) !== '' && $this->hasEntry(['paypal_payer_id' => $payerId]);
    }

    /**
     * Returns whether there is an entry with all the values.
     *
     * @param array $values
     *
     * @phpstan-param array<string, string> $values
     *
     * @return bool
     */
    private function hasEntry(array $values): bool
    {
        $collection = $this->collectionFactory->create();

        foreach ($values as $fieldName => $value) {
            $value = trim($value);

            $collection->addFieldToFilter($fieldName, $value === '' ? [['null' => true], ['eq' => '']] : $value);
        }

        return $collection->getSize() > 0;
    }
}
