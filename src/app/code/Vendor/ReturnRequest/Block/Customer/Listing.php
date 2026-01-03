<?php
namespace Vendor\ReturnRequest\Block\Customer;

use Magento\Framework\View\Element\Template;
use Magento\Authorization\Model\UserContextInterface;
use Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest\CollectionFactory;

class Listing extends Template
{
    /**
     * @var UserContextInterface
     */
    protected $userContext;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var \Magento\Customer\Model\Session
     */
    protected $customerSession;

    /**
     * @param Template\Context $context
     * @param UserContextInterface $userContext
     * @param CollectionFactory $collectionFactory
     * @param \Magento\Customer\Model\Session $customerSession
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        UserContextInterface $userContext,
        CollectionFactory $collectionFactory,
        \Magento\Customer\Model\Session $customerSession,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->userContext       = $userContext;
        $this->collectionFactory = $collectionFactory;
        $this->customerSession = $customerSession;
    }

    /**
     * GetCustomerId function
     *
     * @return int
     */
    public function getCustomerId()
    {
        // Returns customer ID when logged in, 0 otherwise
        return (int)$this->userContext->getUserId();
    }

    /**
     * Undocumented function
     *
     * @return \Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest\Collection
     */
    public function getReturnRequests()
    {
        $customerId = (int)$this->getData('customer_id');
        return $this->collectionFactory->create()
            ->addFieldToFilter('customer_id', $customerId)
            ->setOrder('created_at', 'DESC');
    }

    /**
     * GetViewUrl function
     *
     * @param Vendor\ReturnRequest\Model\ReturnRequest $request
     * @return string
     */
    public function getViewUrl($request)
    {
        return $this->getUrl('returnrequest/customer/view', ['id' => $request->getId()]);
    }
}
