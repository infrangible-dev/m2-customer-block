<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Model;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Magento\Framework\App\Area;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Sales\Model\Order;
use Psr\Log\LoggerInterface;

/**
 * Informs the shop about an order that was put on hold.
 */
class Notification
{
    private const CONFIG_PATH = 'infrangible_customerblock/order_notification/';

    /**
     * @param Stores $storeHelper
     * @param LoggerInterface $logging
     * @param TransportBuilder $transportBuilder
     * @param Variables $variables
     */
    public function __construct(
        protected Stores $storeHelper,
        protected LoggerInterface $logging,
        protected TransportBuilder $transportBuilder,
        protected Variables $variables
    ) {
    }

    /**
     * Sends the email to all receivers in the configuration. Errors are only logged, the order stays on hold.
     *
     * @param Order $order
     *
     * @return void
     */
    public function send(Order $order): void
    {
        $receivers = array_filter($this->storeHelper->getExplodedConfigValues(self::CONFIG_PATH . 'receiver'));

        if ($receivers === []) {
            return;
        }

        try {
            $storeId = $this->variables->intValue($order->getStoreId());

            $this->transportBuilder->setFromByScope(
                $this->variables->stringValue($this->storeHelper->getStoreConfig(self::CONFIG_PATH . 'identity')),
                $storeId
            );

            foreach ($receivers as $receiver) {
                $this->transportBuilder->addTo($this->variables->stringValue($receiver));
            }

            $this->transportBuilder->setTemplateIdentifier(
                $this->variables->stringValue($this->storeHelper->getStoreConfig(self::CONFIG_PATH . 'template'))
            );
            $this->transportBuilder->setTemplateOptions(['area' => Area::AREA_FRONTEND, 'store' => $storeId]);
            $this->transportBuilder->setTemplateVars(['order' => $order]);

            $this->transportBuilder->getTransport()->sendMessage();
        } catch (Exception $exception) {
            $this->logging->error($exception);
        }
    }
}
