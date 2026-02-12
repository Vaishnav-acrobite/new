<?php
/**
 * Copyright © Acrobite All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Acrobite\CookiePolicy\Model;

use Acrobite\CookiePolicy\Api\ConsentLogRepositoryInterface;
use Acrobite\CookiePolicy\Api\Data\ConsentLogInterface;
use Acrobite\CookiePolicy\Api\Data\ConsentLogInterfaceFactory;
use Acrobite\CookiePolicy\Model\ResourceModel\ConsentLog as ResourceConsent;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Repository class for managing cookie consent logs.
 */
class ConsentLogRepository implements ConsentLogRepositoryInterface
{
    /**
     * @var ResourceConsent
     */
    protected $resource;

    /**
     * @var ConsentLogInterfaceFactory
     */
    protected $consentLogFactory;

    /**
     * Initialize resource model.
     *
     * @param ResourceConsent $resource
     * @param ConsentLogInterfaceFactory $consentLogFactory
     */
    public function __construct(
        ResourceConsent $resource,
        ConsentLogInterfaceFactory $consentLogFactory
    ) {
        $this->resource = $resource;
        $this->consentLogFactory = $consentLogFactory;
    }

    /**
     * Save cookie consent log data.
     *
     * @param ConsentLogInterface $consentLog
     * @return ConsentLogInterface
     * @throws CouldNotSaveException
     */
    public function save(ConsentLogInterface $consentLog)
    {
        try {
            $this->resource->save($consentLog);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save the cookie consent log: %1', $exception->getMessage())
            );
        }
        return $consentLog;
    }

    /**
     * Get consent log by ID
     *
     * @param int $logId
     * @return ConsentLogInterface
     * @throws NoSuchEntityException
     */
    public function getById($logId)
    {
        $consentLog = $this->consentLogFactory->create();
        $this->resource->load($consentLog, $logId);
        if (!$consentLog->getLogId()) {
            throw new NoSuchEntityException(__('Consent log with id "%1" does not exist.', $logId));
        }
        return $consentLog;
    }
}
