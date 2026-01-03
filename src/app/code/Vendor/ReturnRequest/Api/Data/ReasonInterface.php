<?php
namespace Vendor\ReturnRequest\Api\Data;

interface ReasonInterface
{
    public const ENTITY_ID  = 'entity_id';
    public const REASON     = 'reason';
    public const STATUS     = 'status';
    public const CREATED_AT = 'created_at';

    /**
     * GetEntityId function
     *
     * @return int|string
     */
    public function getEntityId();

    /**
     * SetEntityId function
     *
     * @param string|int $id
     * @return ReasonInterface
     */
    public function setEntityId($id);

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
     * @return ReasonInterface
     */
    public function setReason($reason);

    /**
     * GetStatus function
     *
     * @return string
     */
    public function getStatus();

    /**
     * SetStatus function
     *
     * @param string $status
     * @return ReasonInterface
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
     * @param string $createdAt
     * @return ReasonInterface
     */
    public function setCreatedAt($createdAt);
}
