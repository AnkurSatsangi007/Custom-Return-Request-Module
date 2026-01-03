<?php
namespace Vendor\ReturnRequest\Model;

use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterfaceFactory;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Vendor\ReturnRequest\Api\Data\ReturnRequestInterface;
use Vendor\ReturnRequest\Api\ReturnRequestRepositoryInterface;
use Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest as ReturnRequestResource;
use Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest\CollectionFactory as ReturnRequestCollectionFactory;

class ReturnRequestRepository implements ReturnRequestRepositoryInterface
{
    /** @var ReturnRequestResource */
    private $resource;

    /** @var ReturnRequestFactory */
    private $returnRequestFactory;

    /** @var ReturnRequestCollectionFactory */
    private $collectionFactory;

    /** @var SearchResultsInterfaceFactory */
    private $searchResultsFactory;

    /** @var CollectionProcessorInterface */
    private $collectionProcessor;

    /**
     * @param ReturnRequestResource $resource
     * @param ReturnRequestFactory $returnRequestFactory
     * @param ReturnRequestCollectionFactory $collectionFactory
     * @param SearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ReturnRequestResource $resource,
        ReturnRequestFactory $returnRequestFactory,
        ReturnRequestCollectionFactory $collectionFactory,
        SearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource             = $resource;
        $this->returnRequestFactory = $returnRequestFactory;
        $this->collectionFactory    = $collectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor  = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(ReturnRequestInterface $returnRequest)
    {
        try {
            $this->resource->save($returnRequest);
        } catch (\Throwable $e) {
            throw new CouldNotSaveException(
                __('Could not save return request: %1', $e->getMessage())
            );
        }
        return $returnRequest;
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        /** @var \Vendor\ReturnRequest\Model\ReturnRequest $returnRequest */
        $returnRequest = $this->returnRequestFactory->create();
        $this->resource->load($returnRequest, $id);

        if (!$returnRequest->getId()) {
            throw new NoSuchEntityException(
                __('Return request with ID "%1" does not exist.', $id)
            );
        }

        return $returnRequest;
    }

    /**
     * @inheritDoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria)
    {
        $collection = $this->collectionFactory->create();

        $this->collectionProcessor->process($searchCriteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(ReturnRequestInterface $returnRequest)
    {
        try {
            $this->resource->delete($returnRequest);
        } catch (\Throwable $e) {
            throw new CouldNotDeleteException(
                __('Could not delete return request: %1', $e->getMessage())
            );
        }

        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($id)
    {
        $returnRequest = $this->getById($id);
        return $this->delete($returnRequest);
    }
}
