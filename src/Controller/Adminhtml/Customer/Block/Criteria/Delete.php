<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Controller\Adminhtml\Customer\Block\Criteria;

use Infrangible\CustomerBlock\Traits\Criteria;

/**
 * Deletes an entry.
 */
class Delete extends \Infrangible\BackendWidget\Controller\Backend\Object\Delete
{
    use Criteria;

    /**
     * Returns the message after deleting.
     *
     * @return string
     */
    protected function getObjectDeletedMessage(): string
    {
        return (string)__('Successfully deleted criteria.');
    }
}
