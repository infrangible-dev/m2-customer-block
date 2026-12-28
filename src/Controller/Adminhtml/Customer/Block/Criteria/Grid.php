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
 * Updates the grid of the entries.
 */
class Grid extends \Infrangible\BackendWidget\Controller\Backend\Object\Grid
{
    use Criteria;
}
