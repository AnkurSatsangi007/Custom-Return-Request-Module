<?php
namespace Vendor\ReturnRequest\Controller\Customer;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Customer\Model\Session;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    /** @var Session */
    protected $customerSession;

    /** @var PageFactory */
    protected $resultPageFactory;

    /**
     * @param Context $context
     * @param Session $customerSession
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        Session $customerSession,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->customerSession   = $customerSession;
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * Execute function
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        if (!$this->customerSession->isLoggedIn()) {
            return $this->_redirect('customer/account/login');
        }
        $customerId = $this->customerSession->getCustomerId();
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->set(__('My Returns'));
        // Set data on block by name
        $block = $resultPage->getLayout()->getBlock('customer_return_request_list');
        if ($block) {
            $block->setCustomerId($customerId);
        }
        return $resultPage;
    }
}
