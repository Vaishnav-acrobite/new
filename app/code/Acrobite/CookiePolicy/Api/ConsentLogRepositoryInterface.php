<?php
/**
 * Copyright © Acrobite All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Acrobite\CookiePolicy\Api;

use Acrobite\CookiePolicy\Api\Data\ConsentLogInterface;

/**
 * Consent Log Repository Interface
 */
interface ConsentLogRepositoryInterface
{
    /**
     * Save consent log
     *
     * @param ConsentLogInterface $consentLog
     * @return ConsentLogInterface
     * @throws \Magento\Framework\Exception\CouldNotSaveException
     */
    public function save(ConsentLogInterface $consentLog);

    /**
     * Get consent log by ID
     *
     * @param int $logId
     * @return ConsentLogInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById($logId);
}
