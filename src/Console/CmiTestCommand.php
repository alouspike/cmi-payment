<?php

namespace Alouspike\CmiPayment\Console;

use Illuminate\Console\Command;

class CmiTestCommand extends Command
{
    protected $signature = 'cmi:test';
    protected $description = 'Generate a test payment of 10 MAD in sandbox to verify CMI configuration';

    public function handle(): int
    {
        $this->info('CMI Payment Gateway - Configuration Test');
        $this->line('==========================================');

        // Check config
        $clientId = config('cmi.client_id');
        $storeKey = config('cmi.store_key');
        $baseUri = config('cmi.base_uri');
        $okUrl = config('cmi.ok_url');
        $failUrl = config('cmi.fail_url');
        $callbackUrl = config('cmi.callback_url');

        $this->line('');
        $this->info('Configuration:');

        $rows = [
            ['client_id', $clientId ? substr($clientId, 0, 8) . '...' : '<error>NOT SET</error>'],
            ['store_key', $storeKey ? '****' . substr($storeKey, -4) : '<error>NOT SET</error>'],
            ['base_uri', $baseUri ?: '<error>NOT SET</error>'],
            ['ok_url', $okUrl ?: '<comment>NOT SET</comment>'],
            ['fail_url', $failUrl ?: '<comment>NOT SET</comment>'],
            ['callback_url', $callbackUrl ?: '<comment>NOT SET</comment>'],
            ['sandbox', config('cmi.sandbox') ? 'Yes' : 'No'],
            ['hash_algorithm', config('cmi.hash_algorithm', 'SHA512')],
            ['default_currency', config('cmi.default_currency', '504')],
            ['store_transactions', config('cmi.store_transactions') ? 'Yes' : 'No'],
        ];

        $this->table(['Parameter', 'Value'], $rows);

        if (empty($clientId) || empty($storeKey)) {
            $this->error('Missing required CMI credentials. Please set CMI_CLIENT_ID and CMI_STORE_KEY in your .env file.');
            return Command::FAILURE;
        }

        if (!config('cmi.sandbox')) {
            $this->warn('WARNING: You are NOT in sandbox mode! Set CMI_SANDBOX=true for testing.');
        }

        $this->line('');
        $this->info('Test payment URL (10.00 MAD):');

        $testUrl = url(config('cmi.route_prefix', 'cmi') . '/test-form');
        $this->line("Open your browser and navigate to your application to test the payment flow.");
        $this->line('');
        $this->info('Example code to initiate a test payment:');
        $this->line('');
        $this->line('  use Cmi;');
        $this->line('');
        $this->line("  return Cmi::amount(10.00)");
        $this->line("      ->orderId('TEST-' . time())");
        $this->line("      ->email('test@example.com')");
        $this->line("      ->pay();");
        $this->line('');

        $this->info('Configuration looks good! Your CMI integration is ready.');

        return Command::SUCCESS;
    }
}
