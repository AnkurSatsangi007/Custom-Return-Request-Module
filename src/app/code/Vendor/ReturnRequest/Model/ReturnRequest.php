<?php
namespace Vendor\ReturnRequest\Model;

use Magento\Framework\Model\AbstractModel;
use Vendor\ReturnRequest\Api\Data\ReturnRequestInterface;

class ReturnRequest extends AbstractModel implements ReturnRequestInterface
{
    protected function _construct()
    {
        $this->_init(\Vendor\ReturnRequest\Model\ResourceModel\ReturnRequest::class);
    }

    /**
     * @inheritDoc
     */
    public function getReturnId()
    {
        return (int)$this->getData(self::ENTITY_ID);
    }

    /**
     * @inheritDoc
     */
    public function setReturnId($id)
    {
        return $this->setData(self::ENTITY_ID, $id);
    }

    /**
     * @inheritDoc
     */
    public function getOrderId()
    {
        return (int)$this->getData(self::ORDER_ID);
    }

    /**
     * @inheritDoc
     */
    public function setOrderId($id)
    {
        return $this->setData(self::ORDER_ID, $id);
    }

    /**
     * @inheritDoc
     */
    public function getCustomerId()
    {
        return (int)$this->getData(self::CUSTOMER_ID);
    }

    /**
     * @inheritDoc
     */
    public function setCustomerId($id)
    {
        return $this->setData(self::CUSTOMER_ID, $id);
    }

    /**
     * @inheritDoc
     */
    public function getReason()
    {
        return (string)$this->getData(self::REASON);
    }

    /**
     * @inheritDoc
     */
    public function setReason($reason)
    {
        return $this->setData(self::REASON, $reason);
    }

    /**
     * @inheritDoc
     */
    public function getDescription()
    {
        return (string)$this->getData(self::DESCRIPTION);
    }

    /**
     * @inheritDoc
     */
    public function setDescription($description)
    {
        return $this->setData(self::DESCRIPTION, $description);
    }

    /**
     * @inheritDoc
     */
    public function getImagePath()
    {
        return (string)$this->getData(self::IMAGE_PATH);
    }

    /**
     * @inheritDoc
     */
    public function setImagePath($path)
    {
        return $this->setData(self::IMAGE_PATH, $path);
    }

    /**
     * @inheritDoc
     */
    public function getStatus()
    {
        return (string)$this->getData(self::STATUS);
    }

    /**
     * @inheritDoc
     */
    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt()
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt($date)
    {
        return $this->setData(self::CREATED_AT, $date);
    }
}
