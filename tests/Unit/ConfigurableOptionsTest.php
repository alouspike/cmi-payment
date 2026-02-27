<?php

namespace Alouspike\CmiPayment\Tests\Unit;

use Alouspike\CmiPayment\CmiClient;
use Alouspike\CmiPayment\CmiPaymentRequest;
use Alouspike\CmiPayment\Models\CmiTransaction;
use Alouspike\CmiPayment\Tests\TestCase;

class ConfigurableOptionsTest extends TestCase
{
    public function test_default_tran_type_is_preauth(): void
    {
        $request = new CmiPaymentRequest();
        $request->setAmount(100);
        $request->setOrderId('CMD-001');
        $request->setEmail('test@test.com');

        $fields = $request->toArray();

        $this->assertEquals('PreAuth', $fields['TranType']);
    }

    public function test_tran_type_can_be_configured(): void
    {
        config()->set('cmi.tran_type', 'Auth');

        $request = new CmiPaymentRequest();
        $request->setAmount(100);
        $request->setOrderId('CMD-001');
        $request->setEmail('test@test.com');

        $fields = $request->toArray();

        $this->assertEquals('Auth', $fields['TranType']);
    }

    public function test_default_store_type_is_3d_pay_hosting(): void
    {
        $request = new CmiPaymentRequest();
        $request->setAmount(100);
        $request->setOrderId('CMD-001');
        $request->setEmail('test@test.com');

        $fields = $request->toArray();

        $this->assertEquals('3D_PAY_HOSTING', $fields['storetype']);
    }

    public function test_store_type_can_be_configured(): void
    {
        config()->set('cmi.store_type', '3D_PAY');

        $request = new CmiPaymentRequest();
        $request->setAmount(100);
        $request->setOrderId('CMD-001');
        $request->setEmail('test@test.com');

        $fields = $request->toArray();

        $this->assertEquals('3D_PAY', $fields['storetype']);
    }

    public function test_default_redirect_view_is_cmi_redirect(): void
    {
        $client = new CmiClient();
        $response = $client
            ->amount(100)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->pay();

        $content = $response->getContent();
        $this->assertStringContainsString('cmi-payment-form', $content);
    }

    public function test_redirect_view_can_be_configured(): void
    {
        $this->app['view']->addNamespace('custom', __DIR__ . '/views');

        config()->set('cmi.redirect_view', 'custom::test-redirect');

        // Create the test view directory and file
        $viewDir = __DIR__ . '/views';
        if (!is_dir($viewDir)) {
            mkdir($viewDir, 0755, true);
        }
        file_put_contents($viewDir . '/test-redirect.blade.php', '<form id="custom-form"></form>');

        $client = new CmiClient();
        $response = $client
            ->amount(100)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->pay();

        $content = $response->getContent();
        $this->assertStringContainsString('custom-form', $content);

        // Cleanup
        @unlink($viewDir . '/test-redirect.blade.php');
        @rmdir($viewDir);
    }

    public function test_default_table_name_is_cmi_transactions(): void
    {
        $model = new CmiTransaction();
        $this->assertEquals('cmi_transactions', $model->getTable());
    }

    public function test_table_name_can_be_configured(): void
    {
        config()->set('cmi.table_name', 'payment_records');

        $model = new CmiTransaction();
        $this->assertEquals('payment_records', $model->getTable());
    }

    public function test_default_transaction_model_is_cmi_transaction(): void
    {
        $modelClass = config('cmi.transaction_model');
        $this->assertEquals(CmiTransaction::class, $modelClass);
    }

    public function test_transaction_model_can_be_configured(): void
    {
        config()->set('cmi.transaction_model', 'App\\Models\\CustomTransaction');

        $modelClass = config('cmi.transaction_model');
        $this->assertEquals('App\\Models\\CustomTransaction', $modelClass);
    }

    public function test_tran_type_appears_in_pay_form(): void
    {
        config()->set('cmi.tran_type', 'Auth');

        $client = new CmiClient();
        $response = $client
            ->amount(100)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->pay();

        $content = $response->getContent();
        $this->assertStringContainsString('Auth', $content);
    }

    public function test_store_type_appears_in_pay_form(): void
    {
        config()->set('cmi.store_type', '3D_PAY');

        $client = new CmiClient();
        $response = $client
            ->amount(100)
            ->orderId('CMD-001')
            ->email('test@test.com')
            ->pay();

        $content = $response->getContent();
        $this->assertStringContainsString('3D_PAY', $content);
    }
}
