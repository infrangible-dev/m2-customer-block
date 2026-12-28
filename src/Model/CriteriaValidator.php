<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Model;

use FeWeDev\Base\Variables;
use Magento\Framework\Exception\LocalizedException;

/**
 * Checks entries before they are saved: incomplete ones would never match an order.
 */
class CriteriaValidator
{
    private const FIELD_NAMES = [
        'email',
        'firstname',
        'lastname',
        'street_1',
        'street_2',
        'postcode',
        'city',
        'paypal_payer_id'
    ];

    /** Length of the columns in the database. */
    private const MAX_LENGTH = 255;

    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Checks an entry, and removes spaces around the values.
     *
     * @param Criteria $criteria
     *
     * @return void
     * @throws LocalizedException
     */
    public function validate(Criteria $criteria): void
    {
        $values = [];

        foreach (self::FIELD_NAMES as $fieldName) {
            $values[$fieldName] = trim($this->variables->stringValueOrDefault($criteria->getData($fieldName)));

            if (mb_strlen($values[$fieldName]) > self::MAX_LENGTH) {
                throw new LocalizedException(__('The values can have at most %1 characters.', self::MAX_LENGTH));
            }
        }

        $this->validateValues($values);

        foreach ($values as $fieldName => $value) {
            $criteria->setData($fieldName, $value === '' ? null : $value);
        }
    }

    /**
     * Checks that at least one kind of entry is complete, and no other one is incomplete.
     *
     * @param array $values
     *
     * @phpstan-param array<string, string> $values
     *
     * @return void
     * @throws LocalizedException
     */
    private function validateValues(array $values): void
    {
        $hasCustomer = $values['firstname'] . $values['lastname'] !== '';
        $hasAddress = $values['street_1'] . $values['street_2'] . $values['postcode'] !== '';

        if ($values['email'] !== '' && filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
            throw new LocalizedException(__('Please enter a valid email address.'));
        }

        if ($hasCustomer && ($values['firstname'] === '' || $values['lastname'] === '' || $values['city'] === '')) {
            throw new LocalizedException(__('Please enter the first name, the last name and the city.'));
        }

        if ($hasAddress && ($values['street_1'] === '' || $values['city'] === '')) {
            throw new LocalizedException(__('Please enter the street and the city.'));
        }

        if (! $hasCustomer && ! $hasAddress) {
            if ($values['city'] !== '') {
                throw new LocalizedException(__('Please enter a name or an address in addition to the city.'));
            }

            if ($values['email'] === '' && $values['paypal_payer_id'] === '') {
                throw new LocalizedException(__('Please enter at least one criterion.'));
            }
        }
    }
}
