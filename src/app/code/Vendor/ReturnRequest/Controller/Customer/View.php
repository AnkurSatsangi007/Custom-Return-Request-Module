<?php
namespace Vendor\ReturnRequest\Controller\Customer;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Customer\Model\Session;
use Magento\Framework\View\Result\PageFactory;
use Vendor\ReturnRequest\Api\ReturnRequestRepositoryInterface;

class View extends Action
{
    /**
     * @var Session
     */
    protected $customerSession;

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var ReturnRequestRepositoryInterface
     */
    protected $repository;

    /**
     * @param Context $context
     * @param Session $customerSession
     * @param PageFactory $resultPageFactory
     * @param ReturnRequestRepositoryInterface $repository
     */
    public function __construct(
        Context $context,
        Session $customerSession,
        PageFactory $resultPageFactory,
        ReturnRequestRepositoryInterface $repository
    ) {
        parent::__construct($context);
        $this->customerSession   = $customerSession;
        $this->resultPageFactory = $resultPageFactory;
        $this->repository        = $repository;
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
        $id = (int)$this->getRequest()->getParam('id');
        if (!$id) {
            return $this->_redirect('returnrequest/customer/index');
        }

        $request = $this->repository->getById($id);
        if ($request->getCustomerId() != $this->customerSession->getCustomerId()) {
            return $this->_redirect('returnrequest/customer/index');
        }

        $page = $this->resultPageFactory->create();
        $page->getConfig()->getTitle()->set(__('Return Request #%1', $id));
        // Set data on block by name
        $block = $page->getLayout()->getBlock('customer_return_request_view');
        if ($block) {
            $block->setCustomerId($customerId);
        }
        return $page;
    }
}
