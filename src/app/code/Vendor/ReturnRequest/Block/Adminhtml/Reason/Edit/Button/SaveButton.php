<?php
namespace Vendor\ReturnRequest\Block\Adminhtml\Reason\Edit\Button;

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
        return [
            'label' => __('Save'),
            'class' => 'save primary',
            'data_attribute' => [
                'mage-init' => [
                    'buttonAdapter' => [
                        'actions' => [
                            [
                                'targetName' => 'return_request_form.return_request_form',
                                'actionName' => 'save',
                                'params' => [
                                    true,          // close on save
                                    ['back' => 'close'] // extra params if needed
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            'sort_order' => 20,
        ];
    }
}
