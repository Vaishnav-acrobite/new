<?php
/**
 * Copyright © Acrobite All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Acrobite\CookiePolicy\Model;

use Magento\Framework\Model\AbstractModel;
use Acrobite\CookiePolicy\Api\Data\ConsentLogInterface;

/**
 * Consent Log Model
 */
class ConsentLog extends AbstractModel implements ConsentLogInterface
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Acrobite\CookiePolicy\Model\ResourceModel\ConsentLog::class);
    }

    /**
     * Get log ID
     *
     * @return int|null
     */
    public function getLogId()
    {
        return $this->getData('log_id');
    }

    /**
     * Set log ID
     *
     * @param int $id
     * @return $this
     */
    public function setLogId($id)
    {
        return $this->setData('log_id', $id);
    }

    /**
     * Get entity ID
     *
     * @return int|null
     */
    public function getEntityId()
    {
        return $this->getData('log_id');
    }

    /**
     * Set entity ID
     *
     * @param int $id
     * @return $this
     */
    public function setEntityId($id)
    {
        return $this->setData('log_id', $id);
    }

    /**
     * Get customer ID
     *
     * @return int|null
     */
    public function getCustomerId()
    {
        return $this->getData('customer_id');
    }

    /**
     * Set customer ID
     *
     * @param int $customerId
     * @return $this
     */
    public function setCustomerId($customerId)
    {
        return $this->setData('customer_id', $customerId);
    }

    /**
     * Get creation time
     *
     * @return string|null
     */
    public function getCreationTime()
    {
        return $this->getData('creation_time');
    }

    /**
     * Set creation time
     *
     * @param string $creationTime
     * @return $this
     */
    public function setCreationTime($creationTime)
    {
        return $this->setData('creation_time', $creationTime);
    }
}
