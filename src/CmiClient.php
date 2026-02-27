<?php

namespace Alouspike\CmiPayment;

use Alouspike\CmiPayment\Enums\Currency;
use Alouspike\CmiPayment\Enums\Language;
use Alouspike\CmiPayment\Exceptions\CmiException;
use Alouspike\CmiPayment\Exceptions\InvalidConfigurationException;
use Illuminate\Http\Response;

class CmiClient
{
    private CmiPaymentRequest $request;

    public function __construct()
    {
        $this->request = new CmiPaymentRequest();
    }

    /**
     * Set the payment amount.
     */
    public function amount(float $amount): self
    {
        $this->request->setAmount($amount);
        return $this;
    }

    /**
     * Set the order ID.
     */
    public function orderId(string $orderId): self
    {
        $this->request->setOrderId($orderId);
        return $this;
    }

    /**
     * Set the customer email.
     */
    public function email(string $email): self
    {
        $this->request->setEmail($email);
        return $this;
    }

    /**
     * Set the customer name.
     */
    public function customerName(string $name): self
    {
        $this->request->setCustomerName($name);
        return $this;
    }

    /**
     * Set the customer phone.
     */
    public function phone(string $phone): self
    {
        $this->request->setPhone($phone);
        return $this;
    }

    /**
     * Set the currency.
     */
    public function currency(Currency|string $currency): self
    {
        $this->request->setCurrency($currency);
        return $this;
    }

    /**
     * Set the language.
     */
    public function lang(Language|string $lang): self
    {
        $this->request->setLang($lang);
        return $this;
    }

    /**
     * Set the payment description.
     */
    public function description(string $description): self
    {
        $this->request->setDescription($description);
        return $this;
    }

    /**
     * Set the billing address.
     */
    public function billingAddress(string $street, string $city, string $country): self
    {
        $this->request->setBillingAddress($street, $city, $country);
        return $this;
    }

    /**
     * Set session timeout in seconds.
     */
    public function sessionTimeout(int $seconds): self
    {
        $this->request->setSessionTimeout($seconds);
        return $this;
    }

    /**
     * Set auto redirect behavior.
     */
    public function autoRedirect(bool $value): self
    {
        $this->request->setAutoRedirect($value);
        return $this;
    }

    /**
     * Override the success URL for this payment.
     */
    public function okUrl(string $url): self
    {
        $this->request->setOkUrl($url);
        return $this;
    }

    /**
     * Override the failure URL for this payment.
     */
    public function failUrl(string $url): self
    {
        $this->request->setFailUrl($url);
        return $this;
    }

    /**
     * Override the shop URL for this payment.
     */
    public function shopUrl(string $url): self
    {
        $this->request->setShopUrl($url);
        return $this;
    }

    /**
     * Override the callback URL for this payment.
     */
    public function callbackUrl(string $url): self
    {
        $this->request->setCallbackUrl($url);
        return $this;
    }

    /**
     * Add extra custom data to the payment.
     */
    public function extraData(array $data): self
    {
        $this->request->setExtraData($data);
        return $this;
    }

    /**
     * Use custom credentials (multi-tenant / SaaS).
     */
    public function useCredentials(string $clientId, string $storeKey): self
    {
        $this->request->setClientId($clientId);
        $this->request->setStoreKey($storeKey);
        return $this;
    }

    /**
     * Process the payment — returns the redirect form view.
     *
     * @throws CmiException
     * @throws InvalidConfigurationException
     */
    public function pay(): Response
    {
        $this->request->validate();

        $fields = $this->request->toArray();
        $storeKey = $this->request->getStoreKey();
        $algorithm = config('cmi.hash_algorithm', 'SHA512');

        // Generate the hash
        $fields['HASH'] = CmiHashGenerator::generate($fields, $storeKey, $algorithm);

        // Store pending transaction if enabled
        if (config('cmi.store_transactions', true)) {
            $this->storePendingTransaction($fields);
        }

        $gatewayUrl = config('cmi.base_uri', 'https://testpayment.cmi.co.ma/fim/est3Dgate');

        return response()->view(config('cmi.redirect_view', 'cmi::redirect'), [
            'gatewayUrl' => $gatewayUrl,
            'fields' => $fields,
        ]);
    }

    /**
     * Verify the hash from a CMI callback.
     */
    public function verifyHash(array $requestData, ?string $storeKey = null): bool
    {
        $hash = $requestData['HASH'] ?? null;

        if (empty($hash)) {
            return false;
        }

        $storeKey = $storeKey ?? config('cmi.store_key', '');
        $algorithm = $requestData['hashAlgorithm'] ?? config('cmi.hash_algorithm', 'SHA512');

        return CmiHashGenerator::verify($requestData, $storeKey, $hash, $algorithm);
    }

    /**
     * Store a pending transaction in the database.
     */
    private function storePendingTransaction(array $fields): void
    {
        try {
            $model = config('cmi.transaction_model', Models\CmiTransaction::class);
            $model::create([
                'oid' => $fields['oid'] ?? null,
                'amount' => $fields['amount'] ?? null,
                'currency' => $fields['currency'] ?? null,
                'status' => 'pending',
                'raw_request' => $fields,
            ]);
        } catch (\Throwable) {
            // Silently fail if table doesn't exist or DB is not configured
        }
    }

    /**
     * Reset the client for a new payment request.
     */
    public function reset(): self
    {
        $this->request = new CmiPaymentRequest();
        return $this;
    }
}
