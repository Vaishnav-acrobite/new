<?php
namespace Acrobite\CookiePolicy\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class ConsentLog extends AbstractDb
{
    protected function _construct()
    {
        // Table name: acr_cookie_consent_log
        // Primary key: log_id
        $this->_init('acr_cookie_consent_log', 'log_id');
    }
}
