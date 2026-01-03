<?php
namespace Vendor\ReturnRequest\Block\Adminhtml\Reason\Edit\Button;

use Magento\Backend\Block\Widget\Context;

class GenericButton
{
    /**
     * @var Context
     */
    protected $context;

    /**
     * @param Context $context
     */
    public function __construct(Context $context)
    {
        $this->context = $context;
    }

    /**
     * Get entity_id from request
     * 
     * @return int
     */
    public function getReasonId()
    {
        return (int)$this->context->getRequest()->getParam('entity_id');
    }

    /**
     * Shortcut for URLs
     * 
     * @param string $route
     * @param array $params
     */
    public function getUrl($route = '', $params = [])
    {
        return $this->context->getUrlBuilder()->getUrl($route, $params);
    }
}
