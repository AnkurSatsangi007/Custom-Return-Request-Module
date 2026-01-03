<?php
namespace Vendor\ReturnRequest\Model;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest\CollectionFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\UrlInterface;

class ReturnRequestFormDataProvider extends AbstractDataProvider
{
    /**
     * @var array|null
     */
    protected $loadedData;

    /**
     * @var CustomerRepositoryInterface
     */
    protected $customerRepository;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @param mixed $name
     * @param mixed $primaryFieldName
     * @param mixed $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param CustomerRepositoryInterface $customerRepository
     * @param StoreManagerInterface $storeManager
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        CustomerRepositoryInterface $customerRepository,
        StoreManagerInterface $storeManager,
        array $meta = [],
        array $data = []
    ) {
        $this->collection         = $collectionFactory->create();
        $this->customerRepository = $customerRepository;
        $this->storeManager       = $storeManager;

        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Provide data to UI form
     *
     * @return array
     */
    public function getData()
    {
        if ($this->loadedData !== null) {
            return $this->loadedData;
        }

        $items = $this->collection->getItems();
        foreach ($items as $request) {
            $data = $request->getData();

            // Map customer_name from customer_id
            if (!empty($data['customer_id'])) {
                try {
                    $customer = $this->customerRepository->getById((int)$data['customer_id']);
                    $data['customer_name'] = trim(
                        $customer->getFirstname() . ' ' . $customer->getLastname()
                    );
                } catch (\Exception $e) {
                    $data['customer_name'] = (string)$data['customer_id'];
                }
            }

            // Transform image_path for File (media) UI component
            if (!empty($data['image_path'])) {
                $mediaBaseUrl = $this->storeManager
                    ->getStore()
                    ->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);

                $file = $data['image_path']; // e.g. 'returnrequest/xyz.jpg'
                
                // Format according to fileUploader component requirements
                $imageData = [];
                $imageData['image_path'][0]['name'] = basename($file);
                $imageData['image_path'][0]['url']  = $mediaBaseUrl . $file;
                $imageData['image_path'][0]['size'] = $this->getFileSize($file);
                
                // Merge with existing data
                $data = array_merge($data, $imageData);
            }

            $this->loadedData[$request->getId()] = $data;
        }

        return $this->loadedData ?? [];
    }

    /**
     * Get file size (optional but recommended)
     *
     * @param string $filePath
     * @return int
     */
    protected function getFileSize($filePath)
    {
        try {
            $mediaDirectory = $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
            $absolutePath = str_replace($mediaDirectory, '', $filePath);
            // You may need to use Magento\Framework\Filesystem here
            return 0; // Return 0 or actual file size
        } catch (\Exception $e) {
            return 0;
        }
    }
}
