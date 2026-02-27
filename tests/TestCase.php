<?php

namespace Alouspike\CmiPayment\Tests;

use Alouspike\CmiPayment\CmiServiceProvider;
use Alouspike\CmiPayment\Facades\Cmi;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            CmiServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Cmi' => Cmi::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('cmi.client_id', 'test_client_id');
        $app['config']->set('cmi.store_key', 'test_store_key_123');
        $app['config']->set('cmi.ok_url', 'https://example.com/ok');
        $app['config']->set('cmi.fail_url', 'https://example.com/fail');
        $app['config']->set('cmi.shop_url', 'https://example.com');
        $app['config']->set('cmi.callback_url', 'https://example.com/cmi/callback');
        $app['config']->set('cmi.sandbox', true);
        $app['config']->set('cmi.store_transactions', false);
    }
}
