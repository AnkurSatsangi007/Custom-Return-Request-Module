<?php
namespace Vendor\ReturnRequest\Controller\Adminhtml\ReturnRequest;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;
use Vendor\ReturnRequest\Api\ReturnRequestRepositoryInterface;
use Vendor\ReturnRequest\Api\Data\ReturnRequestInterfaceFactory;

class Save extends Action
{
    public const ADMIN_RESOURCE = 'Vendor_ReturnRequest::returnrequest';

    /**
     * @var ReturnRequestRepositoryInterface
     */
    protected $repository;

    /**
     * @var ReturnRequestInterfaceFactory
     */
    protected $factory;

    /**
     * @param Action\Context $context
     * @param ReturnRequestRepositoryInterface $repository
     * @param ReturnRequestInterfaceFactory $factory
     */
    public function __construct(
        Action\Context $context,
        ReturnRequestRepositoryInterface $repository,
        ReturnRequestInterfaceFactory $factory
    ) {
        parent::__construct($context);
        $this->repository = $repository;
        $this->factory    = $factory;
    }

    /**
     * Execute function
     *
     * @return \Magento\Backend\Model\View\Result\Redirect
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

        if (!$data) {
            return $resultRedirect->setPath('*/*/');
        }

        $id    = isset($data['entity_id']) ? (int)$data['entity_id'] : 0;
        $model = $id ? $this->repository->getById($id) : $this->factory->create();

        try {
            $model->setStatus($data['status'] ?? 'new');

            $this->repository->save($model);
            $this->messageManager->addSuccessMessage(__('Return request saved.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            $this->_getSession()->setFormData($data);
            return $resultRedirect->setPath('*/*/edit', ['entity_id' => $id]);
        }

        return $resultRedirect->setPath('*/*/');
    }
}
