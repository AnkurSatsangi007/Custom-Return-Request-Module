<?php
namespace Vendor\ReturnRequest\Block\Adminhtml\ReturnRequest\Edit\Button;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class SaveButton extends GenericButton implements ButtonProviderInterface
{
    /**
     * GetButtonData function
     *
     * @return array
     */
    public function getButtonData()
    {
        $id = $this->getRequestId();
        if (!$id) {
            return [];
        }

        return [
            'label' => __('Save'),
            'class' => 'save primary',
            'on_click' => sprintf(
                "location.href = '%s';",
                $this->getUrl('returnrequest/returnrequest/approve', ['entity_id' => $id])
            ),
            'sort_order' => 20,
        ];
    }
}
