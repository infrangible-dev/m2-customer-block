<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Test\Unit\Observer;

use Infrangible\Core\Helper\Registry;
use Infrangible\CustomerBlock\Observer\SalesOrderSaveBefore;
use Magento\Framework\Event\Observer;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Model\Order;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * Tests which orders can leave the hold.
 */
class SalesOrderSaveBeforeTest extends TestCase
{
    /**
     * Blocked orders are put on hold again.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testBlocked(): void
    {
        $order = $this->createMock(Order::class);
        $order->expects($this->once())->method('hold');
        $order->expects($this->never())->method('setData');

        $this->save($order, 'holded', false);
    }

    /**
     * An admin can release blocked orders.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testReleased(): void
    {
        $order = $this->createMock(Order::class);
        $order->expects($this->never())->method('hold');
        $order->expects($this->exactly(2))->method('setData')->willReturnMap([
            ['is_blocked', 0, $order],
            ['is_unblocked', 1, $order]
        ]);

        $this->save($order, 'holded', true);
    }

    /**
     * Orders that were not on hold are not changed.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testNotOnHold(): void
    {
        $order = $this->createMock(Order::class);
        $order->expects($this->never())->method('hold');
        $order->expects($this->never())->method('setData');

        $this->save($order, 'new', false);
    }

    /**
     * Calls the observer for a blocked order that gets the state and the status "processing".
     *
     * @param Order&MockObject $order
     * @param string $previousState
     * @param bool $isAdmin
     *
     * @return void
     */
    private function save(Order&MockObject $order, string $previousState, bool $isAdmin): void
    {
        $order->method('getOrigData')->willReturn($previousState);
        $order->method('getData')->willReturnMap([
            ['is_blocked', null, '1'],
            ['state', null, 'processing'],
            ['status', null, 'processing']
        ]);

        $registryHelper = $this->createStub(Registry::class);
        $registryHelper->method('registry')->willReturn($isAdmin ? true : null);

        (new SalesOrderSaveBefore($registryHelper, $this->createStub(LoggerInterface::class)))
            ->execute(new Observer(['order' => $order]));
    }
}
