<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Observer;

use Infrangible\Core\Helper\Registry;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Allows that blocked orders leave the hold while an admin uses "Unhold" in the order or in the order grid.
 */
class AllowUnhold implements ObserverInterface
{
    /** @var string */
    public const REGISTRY_KEY = 'infrangible_customerblock_allow_unhold';

    /**
     * @param Registry $registryHelper
     */
    public function __construct(protected Registry $registryHelper)
    {
    }

    /**
     * Remembers the permission for this request.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $this->registryHelper->register(self::REGISTRY_KEY, true, false, true);
    }
}
