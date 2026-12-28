<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Controller\Adminhtml\Customer\Block\Criteria;

use Infrangible\CustomerBlock\Block\Adminhtml\Criteria\Form\Address;
use Infrangible\CustomerBlock\Block\Adminhtml\Criteria\Form\Customer;
use Infrangible\CustomerBlock\Block\Adminhtml\Criteria\Form\Email;
use Infrangible\CustomerBlock\Block\Adminhtml\Criteria\Form\Paypal;
use Infrangible\CustomerBlock\Traits\Criteria;

/**
 * Shows the form of an entry.
 */
class Edit extends \Infrangible\BackendWidget\Controller\Backend\Object\Edit
{
    use Criteria;

    /**
     * Returns the form for the kind of a new entry, or else the one with all fields.
     *
     * @return string
     */
    protected function getFormContentBlockType(): string
    {
        return match ($this->getRequest()->getParam('type')) {
            'address' => Address::class,
            'customer' => Customer::class,
            'email' => Email::class,
            'paypal' => Paypal::class,
            default => parent::getFormContentBlockType()
        };
    }

    /**
     * Passes the kind of a new entry on, so that its form is shown again after an error.
     *
     * @return array
     * @phpstan-return array<string, string>
     */
    protected function getSaveUrlParams(): array
    {
        $type = $this->getRequest()->getParam('type');

        return is_string($type) ? ['type' => $type] : [];
    }
}
