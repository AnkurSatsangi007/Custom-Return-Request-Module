<?php
namespace Vendor\ReturnRequest\Block\Customer;

use Magento\Framework\View\Element\Template;
use Magento\Customer\Model\Session;
use Vendor\ReturnRequest\Api\ReturnRequestRepositoryInterface;

class View extends Template
{
    /** @var Session */
    protected $customerSession;

    /** @var ReturnRequestRepositoryInterface */
    protected $repository;

    /** @var \Vendor\ReturnRequest\Api\Data\ReturnRequestInterface|null */
    protected $requestModel;

    /**
     * Undocumented function
     *
     * @param Template\Context $context
     * @param Session $customerSession
     * @param ReturnRequestRepositoryInterface $repository
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        Session $customerSession,
        ReturnRequestRepositoryInterface $repository,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->customerSession = $customerSession;
        $this->repository      = $repository;
    }

    /**
     * Get current return request model (null if not valid / not owner)
     * 
     * @return null|\Vendor\ReturnRequest\Api\Data\ReturnRequestInterface
     */
    public function getReturnRequest()
    {
        if ($this->requestModel !== null) {
            return $this->requestModel;
        }

        $id = (int)$this->getRequest()->getParam('id');
        $customerId = (int)$this->getData('customer_id');
        if (!$id || !$customerId) {
            return null;
        }

        try {
            $request = $this->repository->getById($id);
            if ((int)$request->getCustomerId() !== (int)$customerId) {
                return null;
            }
            $this->requestModel = $request;
        } catch (\Exception $e) {
            $this->requestModel = null;
        }

        return $this->requestModel;
    }

    /**
     * GetBackUrl function
     *
     * @return string
     */
    public function getBackUrl()
    {
        return $this->getUrl('returnrequest/customer/index');
    }

    /**
     * GetImageUrl function
     *
     * @return string
     */
    public function getImageUrl()
    {
        $request = $this->getReturnRequest();
        if (!$request || !$request->getImagePath()) {
            return '';
        }

        return $this->_storeManager->getStore()->getBaseUrl(
            \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
        ) . $request->getImagePath();
    }
}
