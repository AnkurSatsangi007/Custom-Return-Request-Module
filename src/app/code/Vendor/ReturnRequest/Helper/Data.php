<?php
namespace Vendor\ReturnRequest\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Area;
use Psr\Log\LoggerInterface;

class Data extends AbstractHelper
{
    // Configuration paths
    public const XML_PATH_ENABLED = 'returnrequest/general/enabled';
    public const XML_PATH_ALLOWED_DAYS = 'returnrequest/general/allowed_days';
    public const XML_PATH_EMAIL_ENABLED = 'returnrequest/email/enabled';
    public const XML_PATH_EMAIL_RECIPIENT = 'returnrequest/email/recipient';
    public const XML_PATH_EMAIL_SENDER = 'returnrequest/email/sender';
    public const XML_PATH_EMAIL_TEMPLATE = 'returnrequest/email/template';
    public const XML_PATH_CUSTOMER_NOTIFICATION = 'returnrequest/email/customer_notification';
    public const XML_PATH_CUSTOMER_TEMPLATE = 'returnrequest/email/customer_template';

    /**
     * @var TransportBuilder
     */
    protected $transportBuilder;

    /**
     * @var StateInterface
     */
    protected $inlineTranslation;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * Constructor
     *
     * @param Context $context
     * @param TransportBuilder $transportBuilder
     * @param StateInterface $inlineTranslation
     * @param StoreManagerInterface $storeManager
     * @param LoggerInterface $logger
     */
    public function __construct(
        Context $context,
        TransportBuilder $transportBuilder,
        StateInterface $inlineTranslation,
        StoreManagerInterface $storeManager,
        LoggerInterface $logger
    ) {
        parent::__construct($context);
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->storeManager = $storeManager;
        $this->logger = $logger;
    }

    /**
     * Check if module is enabled
     *
     * @param integer|null $storeId
     * @return boolean
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get allowed days for return
     *
     * @param integer|null $storeId
     * @return int|null
     */
    public function getAllowedDays(?int $storeId = null): ?int
    {
        $days = $this->scopeConfig->getValue(
            self::XML_PATH_ALLOWED_DAYS,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $days ? (int)$days : null;
    }

    /**
     * Check if admin email notification is enabled
     *
     * @param integer|null $storeId
     * @return boolean
     */
    public function isAdminEmailEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_EMAIL_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get email recipient identity
     *
     * @param integer|null $storeId
     * @return string
     */
    protected function getEmailRecipientIdentity(?int $storeId = null): string
    {
        $recipient = $this->scopeConfig->getValue(
            self::XML_PATH_EMAIL_RECIPIENT,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $recipient ?: 'sales';
    }

    /**
     * Get recipient email address
     *
     * @param integer|null $storeId
     * @return string
     */
    protected function getRecipientEmail(?int $storeId = null): string
    {
        $identity = $this->getEmailRecipientIdentity($storeId);
        return $this->scopeConfig->getValue(
            'trans_email/ident_' . $identity . '/email',
            ScopeInterface::SCOPE_STORE,
            $storeId
        ) ?: '';
    }

    /**
     * Get recipient name
     *
     * @param integer|null $storeId
     * @return string
     */
    protected function getRecipientName(?int $storeId = null): string
    {
        $identity = $this->getEmailRecipientIdentity($storeId);
        return $this->scopeConfig->getValue(
            'trans_email/ident_' . $identity . '/name',
            ScopeInterface::SCOPE_STORE,
            $storeId
        ) ?: 'Store Admin';
    }

    /**
     * Get email sender identity
     *
     * @param integer|null $storeId
     * @return string
     */
    protected function getEmailSender(?int $storeId = null): string
    {
        $sender = $this->scopeConfig->getValue(
            self::XML_PATH_EMAIL_SENDER,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $sender ?: 'sales';
    }

    /**
     * Get email template ID
     *
     * @param integer|null $storeId
     * @return string
     */
    protected function getEmailTemplate(?int $storeId = null): string
    {
        $template = $this->scopeConfig->getValue(
            self::XML_PATH_EMAIL_TEMPLATE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $template ?: 'returnrequest_email_admin_notification';
    }

    /**
     * Check if customer email notification is enabled
     *
     * @param integer|null $storeId
     * @return boolean
     */
    public function isCustomerEmailEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_CUSTOMER_NOTIFICATION,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get customer email template ID
     *
     * @param integer|null $storeId
     * @return string
     */
    protected function getCustomerEmailTemplate(?int $storeId = null): string
    {
        $template = $this->scopeConfig->getValue(
            self::XML_PATH_CUSTOMER_TEMPLATE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $template ?: 'returnrequest_email_customer_notification';
    }

    /**
     * Send email notification to admin (Using Frontend Area)
     *
     * @param array $templateVars
     * @param integer|null $storeId
     * @return boolean
     */
    public function sendAdminEmail(array $templateVars, ?int $storeId = null): bool
    {
        if (!$this->isAdminEmailEnabled($storeId)) {
            return false;
        }

        $recipientEmail = $this->getRecipientEmail($storeId);
        if (empty($recipientEmail)) {
            $this->logger->error('Recipient email not configured for return request notifications.');
            return false;
        }

        try {
            $this->inlineTranslation->suspend();

            if (!$storeId) {
                $storeId = $this->storeManager->getStore()->getId();
            }

            $sender = $this->getEmailSender($storeId);
            $recipientName = $this->getRecipientName($storeId);

            $transport = $this->transportBuilder
                ->setTemplateIdentifier($this->getEmailTemplate($storeId))
                ->setTemplateOptions([
                    'area' => Area::AREA_FRONTEND,  // Changed to frontend
                    'store' => $storeId
                ])
                ->setTemplateVars($templateVars)
                ->setFromByScope($sender, $storeId)
                ->addTo($recipientEmail, $recipientName)
                ->getTransport();

            $transport->sendMessage();

            $this->inlineTranslation->resume();

            $this->logger->info(
                'Return request admin email sent successfully.',
                [
                    'recipient' => $recipientEmail,
                    'order_id' => $templateVars['order_id'] ?? 'N/A'
                ]
            );

            return true;

        } catch (\Exception $e) {
            $this->inlineTranslation->resume();
            $this->logger->error(
                'Error sending admin email: ' . $e->getMessage(),
                ['exception' => $e]
            );
            return false;
        }
    }

    /**
     * Send email notification to customer
     *
     * @param string $customerEmail
     * @param string $customerName
     * @param array $templateVars
     * @param integer|null $storeId
     * @return boolean
     */
    public function sendCustomerEmail(
        string $customerEmail,
        string $customerName,
        array $templateVars,
        ?int $storeId = null
    ): bool {
        if (!$this->isCustomerEmailEnabled($storeId)) {
            return false;
        }

        try {
            $this->inlineTranslation->suspend();

            if (!$storeId) {
                $storeId = $this->storeManager->getStore()->getId();
            }

            $sender = $this->getEmailSender($storeId);

            $transport = $this->transportBuilder
                ->setTemplateIdentifier($this->getCustomerEmailTemplate($storeId))
                ->setTemplateOptions([
                    'area' => Area::AREA_FRONTEND,
                    'store' => $storeId
                ])
                ->setTemplateVars($templateVars)
                ->setFromByScope($sender, $storeId)
                ->addTo($customerEmail, $customerName)
                ->getTransport();

            $transport->sendMessage();

            $this->inlineTranslation->resume();

            $this->logger->info(
                'Return request customer email sent successfully.',
                ['customer_email' => $customerEmail]
            );

            return true;

        } catch (\Exception $e) {
            $this->inlineTranslation->resume();
            $this->logger->error(
                'Error sending customer email: ' . $e->getMessage(),
                ['exception' => $e]
            );
            return false;
        }
    }

    /**
     * Get return request admin view URL
     *
     * @param int $entityId
     * @return string
     */
    public function getAdminViewUrl(int $entityId): string
    {
        return $this->_urlBuilder->getUrl(
            'returnrequest/returnrequest/edit',
            ['entity_id' => $entityId, '_nosid' => true]
        );
    }

    /**
     * Get return request customer view URL
     *
     * @param int $entityId
     * @return string
     */
    public function getCustomerViewUrl(int $entityId): string
    {
        return $this->_urlBuilder->getUrl(
            'returnrequest/customer/view',
            ['id' => $entityId]
        );
    }
}
