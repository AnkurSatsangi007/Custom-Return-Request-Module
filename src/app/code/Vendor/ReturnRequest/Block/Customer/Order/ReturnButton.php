<?php
namespace Vendor\ReturnRequest\Block\Customer\Order;

use Magento\Framework\View\Element\Template;
use Magento\Sales\Api\OrderRepositoryInterface;
use Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest\CollectionFactory as ReturnCollectionFactory;
use Vendor\ReturnRequest\Helper\Data as ReturnRequestHelper;
use Psr\Log\LoggerInterface;

class ReturnButton extends Template
{
    /**
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;

    /**
     * @var ReturnCollectionFactory
     */
    protected $returnCollectionFactory;

    /**
     * @var ReturnRequestHelper
     */
    protected $helper;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * Constructor
     *
     * @param Template\Context $context
     * @param OrderRepositoryInterface $orderRepository
     * @param ReturnCollectionFactory $returnCollectionFactory
     * @param ReturnRequestHelper $helper
     * @param LoggerInterface $logger
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        OrderRepositoryInterface $orderRepository,
        ReturnCollectionFactory $returnCollectionFactory,
        ReturnRequestHelper $helper,
        LoggerInterface $logger,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->orderRepository = $orderRepository;
        $this->returnCollectionFactory = $returnCollectionFactory;
        $this->helper = $helper;
        $this->logger = $logger;
    }

    /**
     * Check if return request button can be shown
     *
     * @return boolean
     */
    public function canShow()
    {
        // Check if module is enabled
        if (!$this->helper->isEnabled()) {
            return false;
        }

        $orderId = (int)$this->getRequest()->getParam('order_id');
        if (!$orderId) {
            return false;
        }

        try {
            $order = $this->orderRepository->get($orderId);

            // Only allow if order is complete
            if ($order->getState() !== \Magento\Sales\Model\Order::STATE_COMPLETE) {
                return false;
            }

            // Check if return period has expired
            if (!$this->isWithinReturnPeriod($order)) {
                return false;
            }

            // Check if return request already exists for this order
            $exists = $this->returnCollectionFactory->create()
                ->addFieldToFilter('order_id', $orderId)
                ->getSize();

            return $exists == 0;

        } catch (\Exception $e) {
            $this->logger->error(
                'Error checking return button visibility: ' . $e->getMessage(),
                ['order_id' => $orderId]
            );
            return false;
        }
    }

    /**
     * Check if order is within return period
     *
     * @param \Magento\Sales\Api\Data\OrderInterface $order
     * @return boolean
     */
    protected function isWithinReturnPeriod($order)
    {
        $allowedDays = $this->helper->getAllowedDays($order->getStoreId());

        // If no limit is set (null or 0), allow returns indefinitely
        if (empty($allowedDays)) {
            return true;
        }

        try {
            // Get order completion date
            $completedAt = $order->getUpdatedAt(); // Or use a custom completion date field
            
            // For better accuracy, check status history for 'complete' state
            $statusHistory = $order->getStatusHistoryCollection()
                ->addFieldToFilter('status', \Magento\Sales\Model\Order::STATE_COMPLETE)
                ->setOrder('created_at', 'DESC')
                ->getFirstItem();

            if ($statusHistory->getId()) {
                $completedAt = $statusHistory->getCreatedAt();
            }

            $completedDate = new \DateTime($completedAt);
            $currentDate = new \DateTime();
            
            $daysDifference = $currentDate->diff($completedDate)->days;

            return $daysDifference <= $allowedDays;

        } catch (\Exception $e) {
            $this->logger->error(
                'Error calculating return period: ' . $e->getMessage(),
                ['order_id' => $order->getId()]
            );
            // If calculation fails, default to allowing return
            return true;
        }
    }

    /**
     * Get return request creation URL
     *
     * @return string
     */
    public function getCreateUrl()
    {
        $orderId = (int)$this->getRequest()->getParam('order_id');
        return $this->getUrl('returnrequest/customer/create', ['order_id' => $orderId]);
    }

    /**
     * Get remaining days for return
     *
     * @return int|null
     */
    public function getRemainingDays()
    {
        $orderId = (int)$this->getRequest()->getParam('order_id');
        if (!$orderId) {
            return null;
        }

        try {
            $order = $this->orderRepository->get($orderId);
            $allowedDays = $this->helper->getAllowedDays($order->getStoreId());

            if (empty($allowedDays)) {
                return null; // Unlimited
            }

            $completedAt = $order->getUpdatedAt();
            
            $statusHistory = $order->getStatusHistoryCollection()
                ->addFieldToFilter('status', \Magento\Sales\Model\Order::STATE_COMPLETE)
                ->setOrder('created_at', 'DESC')
                ->getFirstItem();

            if ($statusHistory->getId()) {
                $completedAt = $statusHistory->getCreatedAt();
            }

            $completedDate = new \DateTime($completedAt);
            $currentDate = new \DateTime();
            
            $daysPassed = $currentDate->diff($completedDate)->days;
            $remainingDays = $allowedDays - $daysPassed;

            return $remainingDays > 0 ? $remainingDays : 0;

        } catch (\Exception $e) {
            $this->logger->error(
                'Error calculating remaining days: ' . $e->getMessage()
            );
            return null;
        }
    }

    /**
     * Get allowed return days from configuration
     *
     * @return int|null
     */
    public function getAllowedDays()
    {
        $orderId = (int)$this->getRequest()->getParam('order_id');
        if (!$orderId) {
            return null;
        }

        try {
            $order = $this->orderRepository->get($orderId);
            return $this->helper->getAllowedDays($order->getStoreId());
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get expiry message for display
     *
     * @return string
     */
    public function getExpiryMessage()
    {
        $remainingDays = $this->getRemainingDays();
        
        if ($remainingDays === null) {
            return ''; // No limit
        }

        if ($remainingDays == 0) {
            return __('Return period has expired.');
        }

        if ($remainingDays == 1) {
            return __('Last day to request return!');
        }

        if ($remainingDays <= 3) {
            return __('Only %1 days left to request return.', $remainingDays);
        }

        return __('You have %1 days to request return.', $remainingDays);
    }
}
