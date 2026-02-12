<?php
/**
 * Copyright © Acrobite All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Acrobite\CookiePolicy\Model\ResourceModel\ConsentLog;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Acrobite\CookiePolicy\Model\ConsentLog as Model;
use Acrobite\CookiePolicy\Model\ResourceModel\ConsentLog as ResourceModel;

/**
 * Consent Log Collection
 */
class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'log_id';

    /**
     * Define resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}
