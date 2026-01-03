<?php
namespace Vendor\ReturnRequest\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Vendor\ReturnRequest\Api\Data\ReturnRequestInterface;

interface ReturnRequestRepositoryInterface
{
    /**
     * Save return request.
     *
     * @param ReturnRequestInterface $returnRequest
     * @return ReturnRequestInterface
     * @throws CouldNotSaveException
     */
    public function save(ReturnRequestInterface $returnRequest);

    /**
     * Get return request by ID.
     *
     * @param int $id
     * @return ReturnRequestInterface
     * @throws NoSuchEntityException
     */
    public function getById($id);

    /**
     * Get list by search criteria.
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return \Magento\Framework\Api\SearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria);

    /**
     * Delete return request.
     *
     * @param ReturnRequestInterface $returnRequest
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(ReturnRequestInterface $returnRequest);

    /**
     * Delete return request by ID.
     *
     * @param int $id
     * @return bool
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById($id);
}
