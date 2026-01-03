<?php
namespace Vendor\ReturnRequest\Model;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Vendor\ReturnRequest\Model\ResourceModel\Reason\CollectionFactory;

class ReasonFormDataProvider extends AbstractDataProvider
{
    /**
     * @var array
     */
    protected $loadedData;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Provide data to UI form (for edit)
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        $items = $this->collection->getItems();
        foreach ($items as $reason) {
            $this->loadedData[$reason->getId()] = $reason->getData();
        }

        return $this->loadedData ?? [];
    }
}
