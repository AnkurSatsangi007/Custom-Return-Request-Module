<?php
namespace Vendor\ReturnRequest\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Reason extends AbstractDb
{
    /**
     * _construct function
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('vendor_return_request_reason', 'entity_id');
    }
}
