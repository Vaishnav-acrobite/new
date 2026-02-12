<?php
/**
 * Copyright © Acrobite All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Acrobite\CookiePolicy\Controller\Consent;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;
use Acrobite\CookiePolicy\Api\Data\ConsentLogInterfaceFactory;
use Acrobite\CookiePolicy\Api\ConsentLogRepositoryInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Request\InvalidRequestException;
use Magento\Framework\App\CsrfAwareActionInterface;

/**
 * Save Consent Action Controller
 */
class Save extends Action implements CsrfAwareActionInterface
{
    /**
     * @var RemoteAddress
     */
    protected $remoteAddress;

    /**
     * @var ConsentLogRepositoryInterface
     */
    protected $consentLogRepository;

    /**
     * @var ConsentLogInterfaceFactory
     */
    protected $consentLogDataFactory;

    /**
     * @var JsonFactory
     */
    protected $resultJsonFactory;

    /**
     * @var CustomerSession
     */
    protected $customerSession;

    /**
     * @param Context $context
     * @param RemoteAddress $remoteAddress
     * @param ConsentLogRepositoryInterface $consentLogRepository
     * @param ConsentLogInterfaceFactory $consentLogDataFactory
     * @param JsonFactory $resultJsonFactory
     * @param CustomerSession $customerSession
     */
    public function __construct(
        Context $context,
        RemoteAddress $remoteAddress,
        ConsentLogRepositoryInterface $consentLogRepository,
        ConsentLogInterfaceFactory $consentLogDataFactory,
        JsonFactory $resultJsonFactory,
        CustomerSession $customerSession
    ) {
        parent::__construct($context);
        $this->remoteAddress = $remoteAddress;
        $this->consentLogRepository = $consentLogRepository;
        $this->consentLogDataFactory = $consentLogDataFactory;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->customerSession = $customerSession;
    }

    /**
     * Save cookie consent log
     *
     * @return \Magento\Framework\Controller\Result\Json
     */
    public function execute()
    {
        /** @var \Magento\Framework\Controller\Result\Json $result */
        $result = $this->resultJsonFactory->create();
        $visitorIp = $this->remoteAddress->getRemoteAddress();
        $params = $this->getRequest()->getParams();

        // Prepare data
        $customerId = null;
        $customerName = $params['name'] ?? 'Guest';
        $customerEmail = $params['email'] ?? null;

        if ($this->customerSession->isLoggedIn()) {
            $customer = $this->customerSession->getCustomer();
            $customerId = $customer->getId();
            $customerName = $customer->getName();
            $customerEmail = $customer->getEmail();
        }

        try {
            /** @var \Acrobite\CookiePolicy\Api\Data\ConsentLogInterface $logModel */
            $logModel = $this->consentLogDataFactory->create();

            $logModel->setData([
                'customer_id'    => $customerId,
                'customer_name'  => $customerName,
                'customer_email' => $customerEmail,
                'ip_address'     => $visitorIp,
                'consent_status' => $params['status'] ?? 'Accepted',
                'website'        => $this->_url->getBaseUrl()
            ]);

            // Delegate saving to the Repository (Business Logic Layer)
            $this->consentLogRepository->save($logModel);

            return $result->setData([
                'success' => true,
                'customer' => $customerName,
                'ip_logged' => $visitorIp
            ]);
        } catch (\Exception $e) {
            return $result->setData(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Create CSRF Validation Exception
     *
     * @param RequestInterface $request
     * @return InvalidRequestException|null
     */
    public function createCsrfValidationException(RequestInterface $request): ?InvalidRequestException
    {
        return null;
    }

    /**
     * Validate CSRF
     *
     * @param RequestInterface $request
     * @return bool|null
     */
    public function validateForCsrf(RequestInterface $request): ?bool
    {
        return true;
    }
}
