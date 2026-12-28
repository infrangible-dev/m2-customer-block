<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Observer;

use Exception;
use Infrangible\Core\Helper\Registry;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;
use Psr\Log\LoggerInterface;

/**
 * Keeps blocked orders on hold until an admin releases them, for example if the payment arrives.
 */
class SalesOrderSaveBefore implements ObserverInterface
{
    /**
     * @param Registry $registryHelper
     * @param LoggerInterface $logging
     */
    public function __construct(protected Registry $registryHelper, protected LoggerInterface $logging)
    {
    }

    /**
     * Puts the order on hold again, or marks it as released.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $order = $observer->getData('order');

        if (! $order instanceof Order || ! $order->getData('is_blocked') || ! $this->isChangeFromHold($order)) {
            return;
        }

        if ($this->registryHelper->registry(AllowUnhold::REGISTRY_KEY)) {
            $order->setData('is_blocked', 0);
            $order->setData('is_unblocked', 1);

            return;
        }

        try {
            $order->hold();
        } catch (Exception $exception) {
            $this->logging->error($exception);
        }
    }

    /**
     * Returns whether the order is about to leave the hold.
     *
     * @param Order $order
     *
     * @return bool
     */
    private function isChangeFromHold(Order $order): bool
    {
        foreach (['state', 'status'] as $fieldName) {
            if ($order->getOrigData($fieldName) === Order::STATE_HOLDED &&
                $order->getData($fieldName) !== Order::STATE_HOLDED) {
                return true;
            }
        }

        return false;
    }
}
