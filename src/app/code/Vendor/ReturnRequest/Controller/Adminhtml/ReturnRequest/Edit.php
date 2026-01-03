<?php
namespace Vendor\ReturnRequest\Controller\Adminhtml\ReturnRequest;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;
use Vendor\ReturnRequest\Api\ReturnRequestRepositoryInterface;

class Edit extends Action
{
    public const ADMIN_RESOURCE = 'Vendor_ReturnRequest::returnrequest';

    /**
     * @var ReturnRequestRepositoryInterface
     */
    protected $repository;

    /**
     * @param Action\Context $context
     * @param ReturnRequestRepositoryInterface $repository
     */
    public function __construct(
        Action\Context $context,
        ReturnRequestRepositoryInterface $repository
    ) {
        parent::__construct($context);
        $this->repository = $repository;
    }

    /**
     * Execute function
     *
     * @return \Magento\Backend\Model\View\Result\Redirect|\Magento\Backend\Model\View\Result\Page
     */
    public function execute()
    {
        $id = (int)$this->getRequest()->getParam('entity_id');

        if ($id) {
            try {
                $this->repository->getById($id);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('This request no longer exists.'));
                $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
                return $resultRedirect->setPath('*/*/');
            }
        }

        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $resultPage->setActiveMenu('Vendor_ReturnRequest::returnrequest');
        $resultPage->getConfig()->getTitle()->prepend(
            $id ? __('Edit Return Request') : __('View Return Request')
        );

        return $resultPage;
    }
}
