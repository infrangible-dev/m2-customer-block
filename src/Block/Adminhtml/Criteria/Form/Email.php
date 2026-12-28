<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Block\Adminhtml\Criteria\Form;

use Infrangible\CustomerBlock\Block\Adminhtml\Criteria\Form;

/**
 * Form for the email address of a blocked customer.
 */
class Email extends Form
{
    /**
     * The form does not contain the shipping address.
     *
     * @return bool
     */
    protected function isAddress(): bool
    {
        return false;
    }

    /**
     * The form does not contain the name and city.
     *
     * @return bool
     */
    protected function isCustomer(): bool
    {
        return false;
    }

    /**
     * The form does not contain the PayPal account.
     *
     * @return bool
     */
    protected function isPaypal(): bool
    {
        return false;
    }
}
