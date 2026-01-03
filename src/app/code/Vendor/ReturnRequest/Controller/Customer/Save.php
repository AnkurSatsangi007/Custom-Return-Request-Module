<?php
namespace Vendor\ReturnRequest\Controller\Customer;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Customer\Model\Session;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Api\OrderRepositoryInterface;
use Vendor\ReturnRequest\Api\Data\ReturnRequestInterfaceFactory;
use Vendor\ReturnRequest\Api\ReturnRequestRepositoryInterface;
use Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest\CollectionFactory as ReturnCollectionFactory;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;
use Vendor\ReturnRequest\Model\ReasonRepository;
use Vendor\ReturnRequest\Helper\Data as ReturnRequestHelper;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Psr\Log\LoggerInterface;

class Save extends Action
{
    /**
     * @var Session
     */
    protected $customerSession;
    
    /**
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;
    
    /**
     * @var ReturnRequestInterfaceFactory
     */
    protected $returnRequestFactory;
    
    /**
     * @var ReturnRequestRepositoryInterface
     */
    protected $returnRequestRepository;
    
    /**
     * @var ReturnCollectionFactory
     */
    protected $returnCollectionFactory;
    
    /**
     * @var UploaderFactory
     */
    protected $uploaderFactory;
    
    /**
     * @var Filesystem
     */
    protected $filesystem;
    
    /**
     * @var ReasonRepository
     */
    protected $reasonRepository;

    /**
     * @var ReturnRequestHelper
     */
    protected $helper;

    /**
     * @var CustomerRepositoryInterface
     */
    protected $customerRepository;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * Constructor
     *
     * @param Context $context
     * @param Session $customerSession
     * @param OrderRepositoryInterface $orderRepository
     * @param ReturnRequestInterfaceFactory $returnRequestFactory
     * @param ReturnRequestRepositoryInterface $returnRequestRepository
     * @param ReturnCollectionFactory $returnCollectionFactory
     * @param UploaderFactory $uploaderFactory
     * @param Filesystem $filesystem
     * @param ReasonRepository $reasonRepository
     * @param ReturnRequestHelper $helper
     * @param CustomerRepositoryInterface $customerRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        Context $context,
        Session $customerSession,
        OrderRepositoryInterface $orderRepository,
        ReturnRequestInterfaceFactory $returnRequestFactory,
        ReturnRequestRepositoryInterface $returnRequestRepository,
        ReturnCollectionFactory $returnCollectionFactory,
        UploaderFactory $uploaderFactory,
        Filesystem $filesystem,
        ReasonRepository $reasonRepository,
        ReturnRequestHelper $helper,
        CustomerRepositoryInterface $customerRepository,
        LoggerInterface $logger
    ) {
        parent::__construct($context);
        $this->customerSession = $customerSession;
        $this->orderRepository = $orderRepository;
        $this->returnRequestFactory = $returnRequestFactory;
        $this->returnRequestRepository = $returnRequestRepository;
        $this->returnCollectionFactory = $returnCollectionFactory;
        $this->uploaderFactory = $uploaderFactory;
        $this->filesystem = $filesystem;
        $this->reasonRepository = $reasonRepository;
        $this->helper = $helper;
        $this->customerRepository = $customerRepository;
        $this->logger = $logger;
    }

    /**
     * Execute action
     *
     * @return \Magento\Framework\Controller\Result\Redirect
     */
    public function execute()
    {
        // Check customer login
        if (!$this->customerSession->isLoggedIn()) {
            return $this->_redirect('customer/account/login');
        }

        // Validate order ID
        $orderId = (int)$this->getRequest()->getParam('order_id');
        if (!$orderId) {
            $this->messageManager->addErrorMessage(__('Invalid order ID.'));
            return $this->_redirect('sales/order/history');
        }

        try {
            // Load and validate order
            $order = $this->orderRepository->get($orderId);
            
            // Verify order ownership
            if ($order->getCustomerId() != $this->customerSession->getCustomerId()) {
                $this->messageManager->addErrorMessage(__('This order does not belong to you.'));
                return $this->_redirect('sales/order/history');
            }

            // Check for existing return request
            $exists = $this->returnCollectionFactory->create()
                ->addFieldToFilter('order_id', $orderId)
                ->getSize();
            
            if ($exists > 0) {
                $this->messageManager->addErrorMessage(
                    __('You have already created a return request for this order.')
                );
                return $this->_redirect('returnrequest/customer/index');
            }

            // Get post data
            $data = $this->getRequest()->getPostValue();

            // Create return request model
            /** @var \Vendor\ReturnRequest\Api\Data\ReturnRequestInterface $model */
            $model = $this->returnRequestFactory->create();
            $model->setOrderId($orderId);
            $model->setCustomerId($this->customerSession->getCustomerId());
            
            // Set reason
            $reasonId = $data['reason'] ?? null;
            if ($reasonId) {
                $reasonModel = $this->reasonRepository->getById($reasonId);
                $model->setReason($reasonModel->getReason());
            }
            
            $model->setDescription($data['description'] ?? null);
            $model->setStatus('new');

            // Handle optional image upload
            if (!empty($_FILES['image']['name'])) {
                try {
                    $uploader = $this->uploaderFactory->create(['fileId' => 'image']);
                    $uploader->setAllowedExtensions(['jpg', 'jpeg', 'gif', 'png']);
                    $uploader->setAllowRenameFiles(true);
                    
                    $mediaDir = $this->filesystem
                        ->getDirectoryRead(DirectoryList::MEDIA)
                        ->getAbsolutePath('returnrequest');
                    
                    $result = $uploader->save($mediaDir);
                    
                    if (!empty($result['file'])) {
                        $model->setImagePath('returnrequest/' . $result['file']);
                    }
                } catch (\Exception $e) {
                    $this->logger->error(
                        'Return request image upload error: ' . $e->getMessage()
                    );
                    $this->messageManager->addWarningMessage(
                        __('Image could not be uploaded, but return request was created.')
                    );
                }
            }

            // Save return request
            $savedModel = $this->returnRequestRepository->save($model);

            // Send admin email notification
            $this->sendAdminNotification($savedModel, $order);

            $this->messageManager->addSuccessMessage(
                __('Your return request has been submitted successfully.')
            );

        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            $this->logger->error('Return request save error: ' . $e->getMessage());
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(
                __('An error occurred while saving the request. Please try again.')
            );
            $this->logger->critical(
                'Critical error in return request save: ' . $e->getMessage(),
                ['exception' => $e]
            );
        }

        return $this->_redirect('returnrequest/customer/index');
    }

    /**
     * Send admin notification email
     *
     * @param \Vendor\ReturnRequest\Api\Data\ReturnRequestInterface $returnRequest
     * @param \Magento\Sales\Api\Data\OrderInterface $order
     * @return void
     */
    protected function sendAdminNotification($returnRequest, $order)
    {
        try {
            // Get customer information
            $customer = $this->customerRepository->getById($returnRequest->getCustomerId());
            $customerName = trim($customer->getFirstname() . ' ' . $customer->getLastname());
            $customerEmail = $customer->getEmail();

            // Prepare email template variables
            $templateVars = [
                'return_id' => $returnRequest->getId(),
                'order_id' => $returnRequest->getOrderId(),
                'order_increment_id' => $order->getIncrementId(),
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'reason' => $returnRequest->getReason() ?: 'N/A',
                'description' => $returnRequest->getDescription() ?: 'No description provided',
                'status' => ucfirst($returnRequest->getStatus()),
                'created_at' => $this->formatDate($returnRequest->getCreatedAt()),
                'view_url' => $this->helper->getAdminViewUrl($returnRequest->getId()),
                'store_name' => $order->getStore()->getName()
            ];

            // Send email via helper
            $this->helper->sendAdminEmail($templateVars, $order->getStoreId());

        } catch (\Exception $e) {
            // Log error but don't interrupt the flow
            $this->logger->error(
                'Failed to send admin notification email: ' . $e->getMessage(),
                [
                    'return_request_id' => $returnRequest->getId(),
                    'order_id' => $order->getId()
                ]
            );
        }
    }

    /**
     * Format date for display
     *
     * @param string $date
     * @return string
     */
    protected function formatDate($date)
    {
        try {
            $dateTime = new \DateTime($date);
            return $dateTime->format('F d, Y h:i A');
        } catch (\Exception $e) {
            return $date;
        }
    }
}
