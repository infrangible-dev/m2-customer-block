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
 * Form for the name and city of a blocked customer.
 */
class Customer extends Form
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
     * The form does not contain the email address.
     *
     * @return bool
     */
    protected function isEmail(): bool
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
