<?php
declare(strict_types=1);

namespace Acrobite\CookiePolicy\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Cookie Policy configuration reader.
 */
class Config
{
    public const XML_PATH_ENABLE = 'acrobite_cookiepolicy/general/enabled';
    public const XML_PATH_ALLOW_CLOSE = 'acrobite_cookiepolicy/general/allow_close';

    /**
     * @var ScopeConfigInterface
     */
    private ScopeConfigInterface $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Check if the cookie policy bar is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Check if customers are allowed to close the cookie bar.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isAllowClose(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ALLOW_CLOSE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
