<?php

namespace Alouspike\CmiPayment\Tests\Feature;

use Alouspike\CmiPayment\CmiHashGenerator;
use Alouspike\CmiPayment\Events\CmiCallbackReceived;
use Alouspike\CmiPayment\Events\CmiPaymentFailed;
use Alouspike\CmiPayment\Events\CmiPaymentSucceeded;
use Alouspike\CmiPayment\Tests\TestCase;
use Illuminate\Support\Facades\Event;

class CmiCallbackTest extends TestCase
{
    private function buildCallbackData(string $procReturnCode = '00', ?string $storeKey = null): array
    {
        $storeKey = $storeKey ?? config('cmi.store_key');
        $algorithm = config('cmi.hash_algorithm', 'SHA512');

        $data = [
            'amount' => '100.00',
            'oid' => 'ORDER-TEST-001',
            'ProcReturnCode' => $procReturnCode,
            'Response' => $procReturnCode === '00' ? 'Approved' : 'Declined',
            'AuthCode' => 'AUTH123',
            'TransId' => 'TRANS456',
            'currency' => '504',
            'hashAlgorithm' => $algorithm,
            'clientIp' => '127.0.0.1',
        ];

        $data['HASH'] = CmiHashGenerator::generate($data, $storeKey, $algorithm);

        return $data;
    }

    public function test_callback_returns_postauth_for_valid_request(): void
    {
        Event::fake();

        $data = $this->buildCallbackData('00');

        $response = $this->post(route('cmi.callback'), $data);

        $response->assertStatus(200);
        $response->assertSee('ACTION=POSTAUTH');
    }

    public function test_callback_dispatches_succeeded_event(): void
    {
        Event::fake();

        $data = $this->buildCallbackData('00');

        $this->post(route('cmi.callback'), $data);

        Event::assertDispatched(CmiCallbackReceived::class);
        Event::assertDispatched(CmiPaymentSucceeded::class);
        Event::assertNotDispatched(CmiPaymentFailed::class);
    }

    public function test_callback_dispatches_failed_event(): void
    {
        Event::fake();

        $data = $this->buildCallbackData('99');

        $this->post(route('cmi.callback'), $data);

        Event::assertDispatched(CmiCallbackReceived::class);
        Event::assertDispatched(CmiPaymentFailed::class);
        Event::assertNotDispatched(CmiPaymentSucceeded::class);
    }

    public function test_callback_rejects_invalid_hash(): void
    {
        Event::fake();

        $data = $this->buildCallbackData('00');
        $data['HASH'] = 'invalid_hash_value';

        $response = $this->post(route('cmi.callback'), $data);

        $response->assertStatus(403);
    }

    public function test_callback_rejects_missing_hash(): void
    {
        Event::fake();

        $data = $this->buildCallbackData('00');
        unset($data['HASH']);

        $response = $this->post(route('cmi.callback'), $data);

        $response->assertStatus(403);
    }

    public function test_callback_rejects_tampered_amount(): void
    {
        Event::fake();

        $data = $this->buildCallbackData('00');
        $data['amount'] = '999.99'; // Tampered

        $response = $this->post(route('cmi.callback'), $data);

        $response->assertStatus(403);
    }

    public function test_callback_route_excludes_csrf(): void
    {
        // This test verifies the route is accessible via POST without CSRF token
        Event::fake();

        $data = $this->buildCallbackData('00');

        $response = $this->post(route('cmi.callback'), $data);

        // If CSRF was enforced, this would return 419
        $this->assertNotEquals(419, $response->getStatusCode());
    }

    public function test_ok_route_is_accessible(): void
    {
        $response = $this->post(route('cmi.ok'), ['oid' => 'TEST-001', 'ProcReturnCode' => '00']);

        $response->assertStatus(200);
    }

    public function test_fail_route_is_accessible(): void
    {
        $response = $this->post(route('cmi.fail'), ['oid' => 'TEST-001', 'ProcReturnCode' => '99']);

        $response->assertStatus(200);
    }
}
