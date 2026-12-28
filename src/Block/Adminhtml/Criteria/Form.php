<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Block\Adminhtml\Criteria;

use Magento\Framework\Data\Form as DataForm;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * Form of an entry with all fields. The forms for the kinds of entries show some of them.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Returns whether the form contains the address.
     *
     * @return bool
     */
    protected function isAddress(): bool
    {
        return true;
    }

    /**
     * Returns whether the form contains the name.
     *
     * @return bool
     */
    protected function isCustomer(): bool
    {
        return true;
    }

    /**
     * Returns whether the form contains the email address.
     *
     * @return bool
     */
    protected function isEmail(): bool
    {
        return true;
    }

    /**
     * Returns whether the form contains the PayPal account.
     *
     * @return bool
     */
    protected function isPaypal(): bool
    {
        return true;
    }

    /**
     * Adds the fields.
     *
     * @param DataForm $form
     *
     * @return void
     */
    protected function prepareFields(DataForm $form): void
    {
        $this->prepareCriteriaFields($form->addFieldset('criteria', ['legend' => __('Criteria')]));
    }

    /**
     * Adds the fields of the kinds of entries.
     *
     * @param Fieldset $criteriaFieldSet
     *
     * @return void
     */
    protected function prepareCriteriaFields(Fieldset $criteriaFieldSet): void
    {
        if ($this->isEmail()) {
            $this->addTextField($criteriaFieldSet, 'email', (string)__('Email'));
        }

        if ($this->isCustomer()) {
            $this->addTextField($criteriaFieldSet, 'firstname', (string)__('First name'));
            $this->addTextField($criteriaFieldSet, 'lastname', (string)__('Last name'));
        }

        if ($this->isAddress()) {
            $this->addTextField($criteriaFieldSet, 'street_1', (string)__('Street (Address Line 1)'));
            $this->addTextField($criteriaFieldSet, 'street_2', (string)__('House Number (Address Line 2)'));
            $this->addTextField($criteriaFieldSet, 'postcode', (string)__('Postcode'));
        }

        if ($this->isAddress() || $this->isCustomer()) {
            $this->addTextField($criteriaFieldSet, 'city', (string)__('City'));
        }

        if ($this->isPaypal()) {
            $this->addTextField($criteriaFieldSet, 'paypal_payer_id', (string)__('PayPal Payer ID'));
        }
    }
}
