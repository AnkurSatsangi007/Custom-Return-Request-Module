<?php
namespace Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * _construct function
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Vendor\ReturnRequest\Model\ReturnRequest::class,
            \Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest::class
        );
    }
}
