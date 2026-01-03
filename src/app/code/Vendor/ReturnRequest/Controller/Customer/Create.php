<?php
namespace Vendor\ReturnRequest\Controller\Customer;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Customer\Model\Session;
use Magento\Framework\View\Result\PageFactory;
use Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest\CollectionFactory as ReturnCollectionFactory;
use Magento\Sales\Api\OrderRepositoryInterface;

class Create extends Action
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
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;

    /**
     * @var ReturnCollectionFactory
     */
    protected $returnCollectionFactory;

    /**
     * @param Context $context
     * @param Session $customerSession
     * @param PageFactory $resultPageFactory
     * @param OrderRepositoryInterface $orderRepository
     * @param ReturnCollectionFactory $returnCollectionFactory
     */
    public function __construct(
        Context $context,
        Session $customerSession,
        PageFactory $resultPageFactory,
        OrderRepositoryInterface $orderRepository,
        ReturnCollectionFactory $returnCollectionFactory
    ) {
        parent::__construct($context);
        $this->customerSession        = $customerSession;
        $this->resultPageFactory      = $resultPageFactory;
        $this->orderRepository        = $orderRepository;
        $this->returnCollectionFactory = $returnCollectionFactory;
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

        $orderId = (int)$this->getRequest()->getParam('order_id');
        if (!$orderId) {
            return $this->_redirect('sales/order/history');
        }

        $order = $this->orderRepository->get($orderId);
        if ($order->getCustomerId() != $this->customerSession->getCustomerId()) {
            return $this->_redirect('sales/order/history');
        }

        // Only one request per order
        $exists = $this->returnCollectionFactory->create()
            ->addFieldToFilter('order_id', $orderId)
            ->getSize();
        if ($exists > 0) {
            $this->messageManager->addErrorMessage(__('You have already created a return request for this order.'));
            return $this->_redirect('returnrequest/customer/index');
        }

        $page = $this->resultPageFactory->create();
        $page->getConfig()->getTitle()->set(__('Request Return'));
        return $page;
    }
}
