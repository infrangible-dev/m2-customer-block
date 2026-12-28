<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Block\Adminhtml\Criteria\Grid;

/**
 * Page with the grid of the entries, and a button to add each kind of entry.
 */
class Container extends \Infrangible\BackendWidget\Block\Grid\Container
{
    /**
     * Replaces the button to add an entry.
     *
     * @return void
     */
    protected function _construct(): void
    {
        parent::_construct();

        $this->buttonList->remove('add');

        $this->addKindButton('customer', (string)__('Add Customer'));
        $this->addKindButton('email', (string)__('Add Email'));
        $this->addKindButton('address', (string)__('Add Address'));
        $this->addKindButton('paypal', (string)__('Add PayPal'));
    }

    /**
     * Adds the button for a kind of entry.
     *
     * @param string $type
     * @param string $label
     *
     * @return void
     */
    private function addKindButton(string $type, string $label): void
    {
        $this->buttonList->add(
            'add_' . $type,
            [
                'label'   => $label,
                'onclick' => sprintf("setLocation('%s')", $this->getUrl('*/*/add', ['type' => $type])),
                'class'   => 'add primary'
            ]
        );
    }
}
