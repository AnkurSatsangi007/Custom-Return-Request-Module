<?php
namespace Vendor\ReturnRequest\Api\Data;

interface ReturnRequestInterface
{
    public const ENTITY_ID   = 'entity_id';
    public const ORDER_ID    = 'order_id';
    public const CUSTOMER_ID = 'customer_id';
    public const REASON      = 'reason';
    public const DESCRIPTION = 'description';
    public const IMAGE_PATH  = 'image_path';
    public const STATUS      = 'status';
    public const CREATED_AT  = 'created_at';

    /**
     * GetReturnId function
     *
     * @return int
     */
    public function getReturnId();

    /**
     * SetReturnId function
     *
     * @param string|int $id
     * @return ReturnRequestInterface
     */
    public function setReturnId($id);

    /**
     * GetOrderId function
     *
     * @return int
     */
    public function getOrderId();

    /**
     * SetOrderId function
     *
     * @param int $id
     * @return ReturnRequestInterface
     */
    public function setOrderId($id);

    /**
     * GetCustomerId function
     *
     * @return int
     */
    public function getCustomerId();

    /**
     * SetCustomerId function
     *
     * @param int $id
     * @return ReturnRequestInterface
     */
    public function setCustomerId($id);

    /**
     * GetReason function
     *
     * @return string
     */
    public function getReason();

    /**
     * SetReason function
     *
     * @param string $reason
     * @return ReturnRequestInterface
     */
    public function setReason($reason);

    /**
     * GetDescription function
     *
     * @return string
     */
    public function getDescription();

    /**
     * SetDescription function
     *
     * @param string $description
     * @return ReturnRequestInterface
     */
    public function setDescription($description);

    /**
     * GetImagePath function
     *
     * @return string
     */
    public function getImagePath();

    /**
     * SetImagePath function
     *
     * @param string $date
     * @return ReturnRequestInterface
     */
    public function setImagePath($path);

    /**
     * GetStatus function
     *
     * @return string
     */
    public function getStatus();

    /**
     * SetStatus function
     *
     * @param string $date
     * @return ReturnRequestInterface
     */
    public function setStatus($status);

    /**
     * GetCreatedAt function
     *
     * @return string
     */
    public function getCreatedAt();

    /**
     * SetCreatedAt function
     *
     * @param string $date
     * @return ReturnRequestInterface
     */
    public function setCreatedAt($date);
}
