<?php
/**
 * Copyright © Acrobite All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Acrobite\CookiePolicy\Cron;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface;
use Acrobite\CookiePolicy\Model\ResourceModel\ConsentLog\CollectionFactory;

/**
 * Cron job class for cleaning up old cookie consent logs.
 */
class CleanLogs
{
    /**
     * Configuration path for log cleaning enabled
     */
    public const XML_PATH_CLEAN_ENABLED = 'acrobite_cookiepolicy/log_cleaning/enabled';

    /**
     * Configuration path for days to keep logs
     */
    public const XML_PATH_CLEAN_DAYS    = 'acrobite_cookiepolicy/log_cleaning/days_to_keep';

    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param CollectionFactory $collectionFactory
     * @param LoggerInterface $logger
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        CollectionFactory $collectionFactory,
        LoggerInterface $logger
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->collectionFactory = $collectionFactory;
        $this->logger = $logger;
    }

    /**
     * Clean up old cookie consent logs based on admin configuration
     *
     * @return void
     */
    public function execute()
    {
        try {
            $isEnabled = $this->scopeConfig->isSetFlag(
                self::XML_PATH_CLEAN_ENABLED,
                ScopeInterface::SCOPE_STORE
            );
            $days = (int)$this->scopeConfig->getValue(
                self::XML_PATH_CLEAN_DAYS,
                ScopeInterface::SCOPE_STORE
            );

            if ($isEnabled && $days > 0) {
                $collection = $this->collectionFactory->create();

                /**
                 * Filter logs older than X days.
                 */
                $collection->addFieldToFilter(
                    'creation_time',
                    ['lt' => new \Zend_Db_Expr("DATE_SUB(NOW(), INTERVAL $days DAY)")]
                );

                $count = $collection->getSize();

                if ($count > 0) {
                    $collection->walk('delete');
                    $this->logger->info(__("CookiePolicy: Cleaned up %1 old log entries.", $count));
                }
            }
        } catch (\Exception $e) {
            $this->logger->error(__("CookiePolicy Cleanup Error: %1", $e->getMessage()));
        }
    }
}
