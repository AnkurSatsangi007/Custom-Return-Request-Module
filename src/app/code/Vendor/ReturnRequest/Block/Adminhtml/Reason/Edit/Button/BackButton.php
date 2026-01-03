<?php
namespace Vendor\ReturnRequest\Block\Adminhtml\Reason\Edit\Button;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class BackButton extends GenericButton implements ButtonProviderInterface
{
    /**
     * GetButtonData function
     *
     * @return array
     */
    public function getButtonData()
    {
        return [
            'label' => __('Back'),
            'on_click' => sprintf("location.href = '%s';", $this->getBackUrl()),
            'class' => 'back',
            'sort_order' => 10,
        ];
    }

    /**
     * GetBackUrl function
     *
     * @return string
     */
    public function getBackUrl()
    {
        // Goes back to your grid: returnrequest/reason/index
        return $this->getUrl('*/*/');
    }
}
