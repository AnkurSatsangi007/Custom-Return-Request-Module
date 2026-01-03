<?php
namespace Vendor\ReturnRequest\Controller\Adminhtml\ReturnRequest;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Vendor\ReturnRequest\Model\ReturnRequestFactory;
use Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest as ReturnRequestResource;

class InlineEdit extends Action
{
    const ADMIN_RESOURCE = 'Vendor_ReturnRequest::returnrequest';

    /**
     * @var JsonFactory
     */
    protected $jsonFactory;

    /**
     * @var ReturnRequestFactory
     */
    protected $requestFactory;

    /**
     * @var ReturnRequestResource
     */
    protected $requestResource;

    /**
     * @param Context $context
     * @param JsonFactory $jsonFactory
     * @param ReturnRequestFactory $requestFactory
     * @param ReturnRequestResource $requestResource
     */
    public function __construct(
        Context $context,
        JsonFactory $jsonFactory,
        ReturnRequestFactory $requestFactory,
        ReturnRequestResource $requestResource
    ) {
        parent::__construct($context);
        $this->jsonFactory     = $jsonFactory;
        $this->requestFactory  = $requestFactory;
        $this->requestResource = $requestResource;
    }

    /**
     * Execute function
     *
     * @return \Magento\Framework\Controller\Result\Json
     */
    public function execute()
    {
        /** @var \Magento\Framework\Controller\Result\Json $resultJson */
        $resultJson = $this->jsonFactory->create();
        $messages   = [];
        $error      = false;

        if (!$this->getRequest()->getParam('isAjax')) {
            return $resultJson->setData([
                'messages' => [__('Please correct the data sent.')],
                'error'    => true,
            ]);
        }

        $postItems = (array)$this->getRequest()->getParam('items', []);
        if (!count($postItems)) {
            return $resultJson->setData([
                'messages' => [__('Please correct the data sent.')],
                'error'    => true,
            ]);
        }

        foreach ($postItems as $id => $data) {
            try {
                /** @var \Vendor\ReturnRequest\Model\ReturnRequest $model */
                $model = $this->requestFactory->create();
                $this->requestResource->load($model, $id);

                if (!$model->getId()) {
                    throw new \Exception(__('Return request with ID %1 no longer exists.', $id));
                }

                // Only status is editable; ignore other fields
                if (isset($data['status'])) {
                    $model->setStatus($data['status']);
                }

                $this->requestResource->save($model);
            } catch (\Exception $e) {
                $messages[] = __('[ID: %1] %2', $id, $e->getMessage());
                $error      = true;
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error'    => $error,
        ]);
    }
}
