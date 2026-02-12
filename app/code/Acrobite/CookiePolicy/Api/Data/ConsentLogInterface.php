<?php
/**
 * Copyright © Acrobite All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Acrobite\CookiePolicy\Api\Data;

/**
 * ConsentLog interface.
 * @api
 */
interface ConsentLogInterface
{
    /**#@+
     * Constants for keys of data array. Must match database column names.
     */
    public const ENTITY_ID      = 'entity_id';
    public const CUSTOMER_ID    = 'customer_id';
    public const CUSTOMER_NAME  = 'customer_name';
    public const CUSTOMER_EMAIL = 'customer_email';
    public const IP_ADDRESS     = 'ip_address';
    public const CONSENT_STATUS = 'consent_status';
    public const WEBSITE        = 'website';
    public const CREATION_TIME  = 'creation_time';
    /**#@-*/

    /**
     * Get EntityId
     *
     * @return int|null
     */
    public function getEntityId();

    /**
     * Set EntityId
     *
     * @param int $id
     * @return \Acrobite\CookiePolicy\Api\Data\ConsentLogInterface
     */
    public function setEntityId($id);

    /**
     * Get CustomerId
     *
     * @return int|null
     */
    public function getCustomerId();

    /**
     * Set CustomerId
     *
     * @param int $customerId
     * @return \Acrobite\CookiePolicy\Api\Data\ConsentLogInterface
     */
    public function setCustomerId($customerId);

    /**
     * Get CreationTime
     *
     * @return string|null
     */
    public function getCreationTime();

    /**
     * Set CreationTime
     *
     * @param string $creationTime
     * @return \Acrobite\CookiePolicy\Api\Data\ConsentLogInterface
     */
    public function setCreationTime($creationTime);
}
