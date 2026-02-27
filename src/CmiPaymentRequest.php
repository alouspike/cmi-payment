<?php

namespace Alouspike\CmiPayment;

use Alouspike\CmiPayment\Enums\Currency;
use Alouspike\CmiPayment\Enums\Language;
use Alouspike\CmiPayment\Exceptions\CmiException;

class CmiPaymentRequest
{
    private float $amount;
    private string $orderId;
    private string $email;
    private string $currency;
    private string $lang;
    private string $customerName = '';
    private string $phone = '';
    private string $description = '';
    private string $billingStreet = '';
    private string $billingCity = '';
    private string $billingCountry = '';
    private ?int $sessionTimeout = null;
    private ?bool $autoRedirect = null;
    private ?string $okUrl = null;
    private ?string $failUrl = null;
    private ?string $shopUrl = null;
    private ?string $callbackUrl = null;
    private array $extraData = [];

    // Multi-tenant credentials override
    private ?string $clientId = null;
    private ?string $storeKey = null;

    public function __construct()
    {
        $this->currency = config('cmi.default_currency', '504');
        $this->lang = config('cmi.default_lang', 'fr');
    }

    public function setAmount(float $amount): self
    {
        $this->amount = $amount;
        return $this;
    }

    public function setOrderId(string $orderId): self
    {
        $this->orderId = $orderId;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function setCustomerName(string $name): self
    {
        $this->customerName = $name;
        return $this;
    }

    public function setPhone(string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    public function setCurrency(Currency|string $currency): self
    {
        $this->currency = $currency instanceof Currency ? $currency->value : $currency;
        return $this;
    }

    public function setLang(Language|string $lang): self
    {
        $this->lang = $lang instanceof Language ? $lang->value : $lang;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function setBillingAddress(string $street, string $city, string $country): self
    {
        $this->billingStreet = $street;
        $this->billingCity = $city;
        $this->billingCountry = $country;
        return $this;
    }

    public function setSessionTimeout(int $seconds): self
    {
        $this->sessionTimeout = $seconds;
        return $this;
    }

    public function setAutoRedirect(bool $value): self
    {
        $this->autoRedirect = $value;
        return $this;
    }

    public function setOkUrl(string $url): self
    {
        $this->okUrl = $url;
        return $this;
    }

    public function setFailUrl(string $url): self
    {
        $this->failUrl = $url;
        return $this;
    }

    public function setShopUrl(string $url): self
    {
        $this->shopUrl = $url;
        return $this;
    }

    public function setCallbackUrl(string $url): self
    {
        $this->callbackUrl = $url;
        return $this;
    }

    public function setExtraData(array $data): self
    {
        $this->extraData = $data;
        return $this;
    }

    public function setClientId(string $clientId): self
    {
        $this->clientId = $clientId;
        return $this;
    }

    public function setStoreKey(string $storeKey): self
    {
        $this->storeKey = $storeKey;
        return $this;
    }

    public function getClientId(): string
    {
        return $this->clientId ?? config('cmi.client_id', '');
    }

    public function getStoreKey(): string
    {
        return $this->storeKey ?? config('cmi.store_key', '');
    }

    /**
     * Validate the payment request data.
     *
     * @throws CmiException
     */
    public function validate(): void
    {
        if (empty($this->amount) || $this->amount <= 0) {
            throw new CmiException('Amount is required and must be greater than 0.');
        }

        if (empty($this->orderId)) {
            throw new CmiException('Order ID is required.');
        }

        if (empty($this->email) || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            throw new CmiException('A valid email address is required.');
        }

        if (empty($this->getClientId())) {
            throw new CmiException('CMI Client ID is not configured.');
        }

        if (empty($this->getStoreKey())) {
            throw new CmiException('CMI Store Key is not configured.');
        }
    }

    /**
     * Build the form fields array for the CMI gateway.
     */
    public function toArray(): array
    {
        $fields = [
            'clientid' => $this->getClientId(),
            'amount' => number_format($this->amount, 2, '.', ''),
            'oid' => $this->orderId,
            'okUrl' => $this->okUrl ?? config('cmi.ok_url', ''),
            'failUrl' => $this->failUrl ?? config('cmi.fail_url', ''),
            'shopurl' => $this->shopUrl ?? config('cmi.shop_url', ''),
            'callbackUrl' => $this->callbackUrl ?? config('cmi.callback_url', ''),
            'TranType' => config('cmi.tran_type', 'PreAuth'),
            'currency' => $this->currency,
            'lang' => $this->lang,
            'encoding' => 'UTF-8',
            'rnd' => microtime(),
            'storetype' => config('cmi.store_type', '3D_PAY_HOSTING'),
            'hashAlgorithm' => config('cmi.hash_algorithm', 'SHA512'),
            'refreshtime' => $this->sessionTimeout ?? config('cmi.session_timeout', 1800),
        ];

        // Optional fields
        if ($this->email) {
            $fields['email'] = $this->email;
        }

        if ($this->customerName) {
            $fields['BillToName'] = $this->customerName;
        }

        if ($this->phone) {
            $fields['tel'] = $this->phone;
        }

        if ($this->description) {
            $fields['description'] = $this->description;
        }

        if ($this->billingStreet) {
            $fields['BillToStreet1'] = $this->billingStreet;
        }

        if ($this->billingCity) {
            $fields['BillToCity'] = $this->billingCity;
        }

        if ($this->billingCountry) {
            $fields['BillToCountry'] = $this->billingCountry;
        }

        $autoRedirect = $this->autoRedirect ?? config('cmi.auto_redirect', true);
        if ($autoRedirect) {
            $fields['AutoRedirect'] = 'true';
        }

        // Extra custom data
        foreach ($this->extraData as $key => $value) {
            $fields[$key] = $value;
        }

        return $fields;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}
