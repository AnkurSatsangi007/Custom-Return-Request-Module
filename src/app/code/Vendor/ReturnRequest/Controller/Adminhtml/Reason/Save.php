<?php
namespace Vendor\ReturnRequest\Controller\Adminhtml\Reason;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;
use Vendor\ReturnRequest\Api\Data\ReasonInterfaceFactory;
use Vendor\ReturnRequest\Api\ReasonRepositoryInterface;

class Save extends Action
{
    public const ADMIN_RESOURCE = 'Vendor_ReturnRequest::reason';

    /**
     * @var ReasonInterfaceFactory
     */
    private $reasonFactory;
    
    /**
     * @var ReasonRepositoryInterface
     */
    private $reasonRepository;

    /**
     * @param Action\Context $context
     * @param ReasonInterfaceFactory $reasonFactory
     * @param ReasonRepositoryInterface $reasonRepository
     */
    public function __construct(
        Action\Context $context,
        ReasonInterfaceFactory $reasonFactory,
        ReasonRepositoryInterface $reasonRepository
    ) {
        parent::__construct($context);
        $this->reasonFactory = $reasonFactory;
        $this->reasonRepository = $reasonRepository;
    }

    /**
     * Execute function
     *
     * @return \Magento\Backend\Model\View\Result\Redirect
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

        if (!$data) {
            return $resultRedirect->setPath('*/*/');
        }

        $id = (int)($data['entity_id'] ?? 0);

        try {
            $model = $id
                ? $this->reasonRepository->getById($id)
                : $this->reasonFactory->create();

            $model->setReason($data['reason'] ?? '');
            $model->setStatus($data['status'] ?? 'new');

            $this->reasonRepository->save($model);
            $this->messageManager->addSuccessMessage(__('Reason saved.'));

            if ($this->getRequest()->getParam('back')) {
                return $resultRedirect->setPath('*/*/edit', ['entity_id' => $model->getEntityId()]);
            }
            return $resultRedirect->setPath('*/*/index');
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            $this->_getSession()->setFormData($data);
            return $resultRedirect->setPath('*/*/edit', ['entity_id' => $id]);
        }
    }
}
