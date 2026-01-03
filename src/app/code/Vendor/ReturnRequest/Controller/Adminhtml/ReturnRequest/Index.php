<?php
namespace Vendor\ReturnRequest\Controller\Adminhtml\ReturnRequest;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'Vendor_ReturnRequest::returnrequest';

    /**
     * Execute function
     *
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $resultPage->setActiveMenu('Vendor_ReturnRequest::returnrequest');
        $resultPage->getConfig()->getTitle()->prepend(__('Return Requests'));
        return $resultPage;
    }
}
