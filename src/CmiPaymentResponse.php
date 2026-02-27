<?php

namespace Alouspike\CmiPayment;

class CmiPaymentResponse
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function isSuccessful(): bool
    {
        return $this->getProcReturnCode() === '00';
    }

    public function isFailed(): bool
    {
        return !$this->isSuccessful();
    }

    public function getProcReturnCode(): ?string
    {
        return $this->data['ProcReturnCode'] ?? null;
    }

    public function getOrderId(): ?string
    {
        return $this->data['oid'] ?? null;
    }

    public function getAmount(): ?string
    {
        return $this->data['amount'] ?? null;
    }

    public function getTransId(): ?string
    {
        return $this->data['TransId'] ?? $this->data['TRANID'] ?? null;
    }

    public function getAuthCode(): ?string
    {
        return $this->data['AuthCode'] ?? null;
    }

    public function getHash(): ?string
    {
        return $this->data['HASH'] ?? null;
    }

    public function getCardBrand(): ?string
    {
        return $this->data['CardBrand'] ?? null;
    }

    public function getMaskedPan(): ?string
    {
        return $this->data['MaskedPan'] ?? $this->data['maskedCreditCard'] ?? null;
    }

    public function getClientIp(): ?string
    {
        return $this->data['clientIp'] ?? null;
    }

    public function getCurrency(): ?string
    {
        return $this->data['currency'] ?? null;
    }

    public function getResponse(): ?string
    {
        return $this->data['Response'] ?? null;
    }

    public function getErrMsg(): ?string
    {
        return $this->data['ErrMsg'] ?? null;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }

    public function toArray(): array
    {
        return $this->data;
    }

    /**
     * Determine the transaction status string.
     */
    public function getStatus(): string
    {
        if ($this->isSuccessful()) {
            return 'approved';
        }

        $code = $this->getProcReturnCode();
        if ($code === null) {
            return 'error';
        }

        return 'declined';
    }
}
