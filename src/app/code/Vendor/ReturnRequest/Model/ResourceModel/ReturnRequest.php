<?php
namespace Vendor\ReturnRequest\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class ReturnRequest extends AbstractDb
{
    /**
     * _construct function
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init('vendor_return_request', 'entity_id');
    }
}
