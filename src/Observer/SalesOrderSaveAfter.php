<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Observer;

use Exception;
use Infrangible\CustomerBlock\Model\Notification;
use Infrangible\CustomerBlock\Model\OrderChecker;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Payment;
use Magento\Sales\Model\ResourceModel\OrderFactory;
use Psr\Log\LoggerInterface;

/**
 * Puts orders of blocked customers on hold as soon as they reach the status of new orders of their payment method.
 */
class SalesOrderSaveAfter implements ObserverInterface
{
    /**
     * @param OrderChecker $orderChecker
     * @param Notification $notification
     * @param LoggerInterface $logging
     * @param OrderFactory $resourceFactory
     */
    public function __construct(
        protected OrderChecker $orderChecker,
        protected Notification $notification,
        protected LoggerInterface $logging,
        protected OrderFactory $resourceFactory
    ) {
    }

    /**
     * Checks the order, unless an admin has already released it.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $order = $observer->getData('order');

        if (! $order instanceof Order ||
            $order->getData('is_unblocked') ||
            ! $this->isChangeTo($order, $this->getNewOrderStatus($order)) ||
            ! $this->orderChecker->isBlocked($order)) {
            return;
        }

        try {
            $order->hold();
            $order->setData('is_blocked', 1);

            $this->resourceFactory->create()->save($order);

            $this->notification->send($order);
        } catch (Exception $exception) {
            $this->logging->error($exception);
        }
    }

    /**
     * Returns the status of new orders in the configuration of the payment method.
     *
     * @param Order $order
     *
     * @return string
     */
    private function getNewOrderStatus(Order $order): string
    {
        $payment = $order->getPayment();

        try {
            $status = $payment instanceof Payment ?
                $payment->getMethodInstance()->getConfigData('order_status') : null;
        } catch (LocalizedException $exception) {
            $this->logging->error($exception);

            $status = null;
        }

        return is_string($status) && $status !== '' ? $status : Order::STATE_PROCESSING;
    }

    /**
     * Returns whether the state or the status of the order has just changed to the value.
     *
     * @param Order $order
     * @param string $value
     *
     * @return bool
     */
    private function isChangeTo(Order $order, string $value): bool
    {
        foreach (['state', 'status'] as $fieldName) {
            if ($order->getData($fieldName) === $value && $order->getOrigData($fieldName) !== $value) {
                return true;
            }
        }

        return false;
    }
}
