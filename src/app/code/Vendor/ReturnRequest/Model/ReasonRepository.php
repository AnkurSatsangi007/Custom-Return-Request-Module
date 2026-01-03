<?php
namespace Vendor\ReturnRequest\Model;

use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterfaceFactory;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Vendor\ReturnRequest\Api\Data\ReasonInterface;
use Vendor\ReturnRequest\Api\ReasonRepositoryInterface;
use Vendor\ReturnRequest\Model\ResourceModel\Reason as ReasonResource;
use Vendor\ReturnRequest\Model\ResourceModel\Reason\CollectionFactory as ReasonCollectionFactory;

class ReasonRepository implements ReasonRepositoryInterface
{
    /** @var ReasonResource */
    private $resource;

    /** @var ReasonFactory */
    private $reasonFactory;

    /** @var ReasonCollectionFactory */
    private $collectionFactory;

    /** @var SearchResultsInterfaceFactory */
    private $searchResultsFactory;

    /** @var CollectionProcessorInterface */
    private $collectionProcessor;

    /**
     * @param ReasonResource $resource
     * @param ReasonFactory $reasonFactory
     * @param ReasonCollectionFactory $collectionFactory
     * @param SearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ReasonResource $resource,
        ReasonFactory $reasonFactory,
        ReasonCollectionFactory $collectionFactory,
        SearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource            = $resource;
        $this->reasonFactory       = $reasonFactory;
        $this->collectionFactory   = $collectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(ReasonInterface $reason)
    {
        try {
            $this->resource->save($reason);
        } catch (\Throwable $e) {
            throw new CouldNotSaveException(
                __('Could not save reason: %1', $e->getMessage())
            );
        }

        return $reason;
    }

    /**
     * @inheritDoc
     */
    public function getById($id)
    {
        /** @var \Vendor\ReturnRequest\Model\Reason $reason */
        $reason = $this->reasonFactory->create();
        $this->resource->load($reason, $id);

        if (!$reason->getId()) {
            throw new NoSuchEntityException(
                __('Reason with ID "%1" does not exist.', $id)
            );
        }

        return $reason;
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
    public function delete(ReasonInterface $reason)
    {
        try {
            $this->resource->delete($reason);
        } catch (\Throwable $e) {
            throw new CouldNotDeleteException(
                __('Could not delete reason: %1', $e->getMessage())
            );
        }

        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($id)
    {
        $reason = $this->getById($id);
        return $this->delete($reason);
    }
}
