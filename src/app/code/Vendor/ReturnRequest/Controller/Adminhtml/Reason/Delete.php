<?php
namespace Vendor\ReturnRequest\Controller\Adminhtml\Reason;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;
use Vendor\ReturnRequest\Api\ReasonRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;

class Delete extends Action
{
    public const ADMIN_RESOURCE = 'Vendor_ReturnRequest::reason';

    /** @var ReasonRepositoryInterface */
    protected $reasonRepository;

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
     * @return \Magento\Backend\Model\View\Result\Redirect
     */
    public function execute()
    {
        $id = (int)$this->getRequest()->getParam('entity_id');
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

        if (!$id) {
            $this->messageManager->addErrorMessage(__('We can\'t find a reason to delete.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            $this->reasonRepository->deleteById($id);
            $this->messageManager->addSuccessMessage(__('The reason has been deleted.'));
        } catch (NoSuchEntityException $e) {
            $this->messageManager->addErrorMessage(__('This reason no longer exists.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        return $resultRedirect->setPath('*/*/');
    }
}
