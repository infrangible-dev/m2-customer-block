<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CustomerBlock\Model\ResourceModel\Criteria;

use Infrangible\CustomerBlock\Model\Criteria;
use Infrangible\CustomerBlock\Model\ResourceModel\Criteria as CriteriaResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Collection of the entries.
 */
class Collection extends AbstractCollection
{
    /** @var array<string, string> Columns of the grid that combine several fields. */
    public const EXPRESSIONS = [
        'name_city'        => "CONCAT_WS(' ', firstname, lastname)",
        'shipping_address' => "CONCAT_WS(', ', street_1, street_2, postcode, city)"
    ];

    /**
     * Filters by fields, or by the combined columns of the grid.
     *
     * @param string|string[] $field
     * @param string|array|null $condition
     *
     * @phpstan-param string|array<int|string, mixed>|null $condition
     *
     * @return $this
     */
    public function addFieldToFilter($field, $condition = null): static
    {
        if (is_string($field) && isset(self::EXPRESSIONS[$field])) {
            $this->getSelect()->where($this->_getConditionSql(self::EXPRESSIONS[$field], $condition ?? ''));

            return $this;
        }

        parent::addFieldToFilter($field, $condition);

        return $this;
    }

    /**
     * Sets the model and its resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Criteria::class, CriteriaResource::class);
    }
}
