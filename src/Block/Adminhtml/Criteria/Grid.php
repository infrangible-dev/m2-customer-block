<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Block\Adminhtml\Criteria;

use Exception;
use Infrangible\CustomerBlock\Model\ResourceModel\Criteria\Collection;
use Magento\Framework\Data\Collection\AbstractDb;

/**
 * Grid of the entries.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Adds the columns that combine several fields.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    protected function prepareCollection(AbstractDb $collection): void
    {
        if ($collection instanceof Collection) {
            foreach (Collection::EXPRESSIONS as $fieldName => $expression) {
                $collection->addExpressionFieldToSelect($fieldName, $expression, []);
            }
        }
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addTextColumn('email', (string)__('Email'));
        $this->addTextColumn('name_city', (string)__('Name'));
        $this->addTextColumn('firstname', (string)__('First name'));
        $this->addTextColumn('lastname', (string)__('Last name'));
        $this->addTextColumn('shipping_address', (string)__('Shipping Address'));
        $this->addTextColumn('street_1', (string)__('Street (Address Line 1)'));
        $this->addTextColumn('street_2', (string)__('House Number (Address Line 2)'));
        $this->addTextColumn('postcode', (string)__('Postcode'));
        $this->addTextColumn('city', (string)__('City'));
        $this->addTextColumn('paypal_payer_id', (string)__('PayPal Payer ID'));
    }

    /**
     * Returns the columns that are hidden by default.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return ['firstname', 'lastname', 'street_1', 'street_2', 'postcode', 'city'];
    }
}
