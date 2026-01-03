<?php
namespace Vendor\ReturnRequest\Ui\Component\Listing\Column;

use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Framework\UrlInterface;
use Magento\Ui\Component\Listing\Columns\Column;

class EditReason extends Column
{
    /** Url paths */
    public const REASON_URL_PATH_EDIT   = 'returnrequest/reason/edit';
    public const REASON_URL_PATH_DELETE = 'returnrequest/reason/delete';

    /** @var UrlInterface */
    protected $urlBuilder;

    /** @var string */
    private $editUrl;

    /**
     * @param ContextInterface $context
     * @param UiComponentFactory $uiComponentFactory
     * @param UrlInterface $urlBuilder
     * @param array $components
     * @param array $data
     * @param string $editUrl
     */
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        UrlInterface $urlBuilder,
        array $components = [],
        array $data = [],
        $editUrl = self::REASON_URL_PATH_EDIT
    ) {
        $this->urlBuilder = $urlBuilder;
        $this->editUrl    = $editUrl;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * Prepare Data Source
     *
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        $name = $this->getData('name');

        foreach ($dataSource['data']['items'] as &$item) {
            if (!isset($item['entity_id'])) {
                continue;
            }

            $reasonId   = (int)$item['entity_id'];
            $reasonText = $item['reason'] ?? '';

            $item[$name]['edit'] = [
                'href'   => $this->urlBuilder->getUrl($this->editUrl, ['entity_id' => $reasonId]),
                'label'  => __('Edit'),
                'hidden' => false,
            ];

            $item[$name]['delete'] = [
                'href'   => $this->urlBuilder->getUrl(self::REASON_URL_PATH_DELETE, ['entity_id' => $reasonId]),
                'label'  => __('Delete'),
                'confirm' => [
                    'title'   => __('Delete "%1"', $reasonText),
                    'message' => __('Are you sure you want to delete the reason "%1"?', $reasonText),
                ],
                'hidden' => false,
            ];
        }

        return $dataSource;
    }
}
