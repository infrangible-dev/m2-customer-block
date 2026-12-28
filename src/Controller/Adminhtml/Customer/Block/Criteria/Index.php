<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Controller\Adminhtml\Customer\Block\Criteria;

use Infrangible\CustomerBlock\Block\Adminhtml\Criteria\Grid\Container;
use Infrangible\CustomerBlock\Traits\Criteria;

/**
 * Shows the grid of the entries.
 */
class Index extends \Infrangible\BackendWidget\Controller\Backend\Object\Index
{
    use Criteria;

    /**
     * Returns the page with a button for each kind of entry.
     *
     * @return string
     */
    protected function getGridBlockType(): string
    {
        return Container::class;
    }
}
