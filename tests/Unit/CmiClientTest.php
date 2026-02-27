<?php

namespace Alouspike\CmiPayment\Tests\Unit;

use Alouspike\CmiPayment\CmiClient;
use Alouspike\CmiPayment\Enums\Currency;
use Alouspike\CmiPayment\Enums\Language;
use Alouspike\CmiPayment\Exceptions\CmiException;
use Alouspike\CmiPayment\Tests\TestCase;

class CmiClientTest extends TestCase
{
    private CmiClient $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = new CmiClient();
    }

    public function test_pay_returns_response_with_valid_data(): void
    {
        $response = $this->client
            ->amount(150.00)
            ->orderId('CMD-001')
            ->email('client@email.com')
            ->pay();

        $this->assertEquals(200, $response->getStatusCode());
        $content = $response->getContent();
        $this->assertStringContainsString('cmi-payment-form', $content);
        $this->assertStringContainsString('150.00', $content);
        $this->assertStringContainsString('CMD-001', $content);
    }

    public function test_pay_throws_exception_without_amount(): void
    {
        $this->expectException(CmiException::class);
        $this->expectExceptionMessage('Amount is required');

        $this->client
            ->orderId('CMD-001')
            ->email('client@email.com')
            ->pay();
    }

    public function test_pay_throws_exception_without_order_id(): void
    {
        $this->expectException(CmiException::class);
        $this->expectExceptionMessage('Order ID is required');

        $this->client
            ->amount(100)
            ->email('client@email.com')
            ->pay();
    }

    public function test_pay_throws_exception_without_email(): void
    {
        $this->expectException(CmiException::class);
        $this->expectExceptionMessage('email');

        $this->client
            ->amount(100)
            ->orderId('CMD-001')
            ->pay();
    }

    public function test_pay_throws_exception_with_invalid_email(): void
    {
        $this->expectException(CmiException::class);
        $this->expectExceptionMessage('email');

        $this->client
            ->amount(100)
            ->orderId('CMD-001')
            ->email('not-an-email')
            ->pay();
    }

    public function test_pay_throws_exception_with_zero_amount(): void
    {
        $this->expectException(CmiException::class);
        $this->expectExceptionMessage('Amount');

        $this->client
            ->amount(0)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->pay();
    }

    public function test_fluent_interface_returns_client_instance(): void
    {
        $result = $this->client->amount(100);
        $this->assertInstanceOf(CmiClient::class, $result);

        $result = $this->client->orderId('CMD-001');
        $this->assertInstanceOf(CmiClient::class, $result);

        $result = $this->client->email('test@test.com');
        $this->assertInstanceOf(CmiClient::class, $result);

        $result = $this->client->currency(Currency::EUR);
        $this->assertInstanceOf(CmiClient::class, $result);

        $result = $this->client->lang(Language::FR);
        $this->assertInstanceOf(CmiClient::class, $result);
    }

    public function test_use_credentials_overrides_config(): void
    {
        $response = $this->client
            ->useCredentials('custom_client', 'custom_key')
            ->amount(100)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->pay();

        $content = $response->getContent();
        $this->assertStringContainsString('custom_client', $content);
    }

    public function test_pay_throws_exception_without_client_id(): void
    {
        $this->app['config']->set('cmi.client_id', '');
        $this->app['config']->set('cmi.store_key', '');

        $this->expectException(CmiException::class);
        $this->expectExceptionMessage('Client ID');

        $client = new CmiClient();
        $client
            ->amount(100)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->pay();
    }

    public function test_verify_hash_returns_true_for_valid_data(): void
    {
        $fields = [
            'amount' => '100.00',
            'oid' => 'ORDER-001',
            'ProcReturnCode' => '00',
        ];

        $storeKey = config('cmi.store_key');
        $algorithm = config('cmi.hash_algorithm', 'SHA512');

        $hash = \Alouspike\CmiPayment\CmiHashGenerator::generate($fields, $storeKey, $algorithm);
        $fields['HASH'] = $hash;
        $fields['hashAlgorithm'] = $algorithm;

        $this->assertTrue($this->client->verifyHash($fields));
    }

    public function test_verify_hash_returns_false_for_missing_hash(): void
    {
        $fields = [
            'amount' => '100.00',
            'oid' => 'ORDER-001',
        ];

        $this->assertFalse($this->client->verifyHash($fields));
    }

    public function test_billing_address_is_included_in_form(): void
    {
        $response = $this->client
            ->amount(100)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->billingAddress('123 Rue Hassan II', 'Casablanca', 'MA')
            ->pay();

        $content = $response->getContent();
        $this->assertStringContainsString('123 Rue Hassan II', $content);
        $this->assertStringContainsString('Casablanca', $content);
    }

    public function test_custom_ok_and_fail_urls(): void
    {
        $response = $this->client
            ->amount(100)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->okUrl('https://custom.com/success')
            ->failUrl('https://custom.com/error')
            ->pay();

        $content = $response->getContent();
        $this->assertStringContainsString('https://custom.com/success', $content);
        $this->assertStringContainsString('https://custom.com/error', $content);
    }
}
