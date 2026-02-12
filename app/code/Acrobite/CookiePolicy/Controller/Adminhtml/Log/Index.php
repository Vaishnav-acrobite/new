<?php
/**
 * Copyright © Acrobite All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Acrobite\CookiePolicy\Controller\Adminhtml\Log;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

/**
 * Cookie Consent Log Index Controller
 */
class Index extends Action
{
    /**
     * Authorization level of a basic admin session
     */
    const ADMIN_RESOURCE = 'Acrobite_CookiePolicy::log';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * Constructor
     *
     * @param Action\Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * Execute action
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Acrobite_CookiePolicy::logs');
        $resultPage->getConfig()->getTitle()->prepend(__('Cookie Consents Log'));
        return $resultPage;
    }
}
