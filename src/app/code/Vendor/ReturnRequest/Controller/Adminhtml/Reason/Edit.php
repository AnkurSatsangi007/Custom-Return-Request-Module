<?php
namespace Vendor\ReturnRequest\Controller\Adminhtml\Reason;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;
use Vendor\ReturnRequest\Api\ReasonRepositoryInterface;

class Edit extends Action
{
    public const ADMIN_RESOURCE = 'Vendor_ReturnRequest::reason';

    /** @var ReasonRepositoryInterface */
    private $reasonRepository;

    /**
     * @param Action\Context $context
     * @param ReasonRepositoryInterface $reasonRepository
     */
    public function __construct(
        Action\Context $context,
        ReasonRepositoryInterface $reasonRepository
    ) {
        parent::__construct($context);
        $this->reasonRepository = $reasonRepository;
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
                $this->reasonRepository->getById($id);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('This reason no longer exists.'));
                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
                return $resultRedirect->setPath('*/*/');
            }
        }

        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $resultPage->setActiveMenu('Vendor_ReturnRequest::reason');
        $title = $id ? __('Edit Reason') : __('New Reason');
        $resultPage->getConfig()->getTitle()->prepend($title);

        return $resultPage;
    }
}
