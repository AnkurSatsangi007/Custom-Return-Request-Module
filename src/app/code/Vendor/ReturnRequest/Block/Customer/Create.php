<?php
namespace Vendor\ReturnRequest\Block\Customer;

use Magento\Framework\View\Element\Template;
use Magento\Sales\Api\OrderRepositoryInterface;
use Vendor\ReturnRequest\Model\ResourceModel\Reason\CollectionFactory as ReasonCollectionFactory;

class Create extends Template
{
    /**
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;

    /**
     * @var ReasonCollectionFactory
     */
    protected $reasonCollectionFactory;

    /**
     * @param Template\Context $context
     * @param OrderRepositoryInterface $orderRepository
     * @param ReasonCollectionFactory $reasonCollectionFactory
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        OrderRepositoryInterface $orderRepository,
        ReasonCollectionFactory $reasonCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->orderRepository        = $orderRepository;
        $this->reasonCollectionFactory = $reasonCollectionFactory;
    }

    /**
     * GetOrder function
     *
     * @return Magento\Sales\Model\Order
     */
    public function getOrder()
    {
        $orderId = (int)$this->getRequest()->getParam('order_id');
        return $this->orderRepository->get($orderId);
    }

    /**
     * GetPostUrl function
     *
     * @return string
     */
    public function getPostUrl()
    {
        $orderId = (int)$this->getRequest()->getParam('order_id');
        return $this->getUrl('returnrequest/customer/save', ['order_id' => $orderId]);
    }

    /**
     * Return array of reasons [ ['value' => id, 'label' => reason], ... ]
     * 
     * @return array
     */
    public function getReasons()
    {
        $collection = $this->reasonCollectionFactory->create()
            ->addFieldToFilter('status', ['eq' => 'active']); // or whatever status you use

        $options = [];
        foreach ($collection as $item) {
            $options[] = [
                'value' => $item->getId(),
                'label' => $item->getReason(),
            ];
        }
        return $options;
    }
}
