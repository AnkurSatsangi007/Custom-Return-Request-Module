<?php
namespace Vendor\ReturnRequest\Model\ResourceModel\Reason;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'entity_id';

    /**
     * _construct function
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Vendor\ReturnRequest\Model\Reason::class,
            \Vendor\ReturnRequest\Model\ResourceModel\Reason::class
        );
    }
}
