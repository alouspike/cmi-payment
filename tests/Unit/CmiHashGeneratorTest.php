<?php

namespace Alouspike\CmiPayment\Tests\Unit;

use Alouspike\CmiPayment\CmiHashGenerator;
use Alouspike\CmiPayment\Tests\TestCase;

class CmiHashGeneratorTest extends TestCase
{
    private string $storeKey = 'test_secret_key';

    public function test_generate_produces_consistent_hash(): void
    {
        $fields = [
            'amount' => '100.00',
            'clientid' => 'MERCHANT001',
            'oid' => 'ORDER-001',
            'currency' => '504',
            'okUrl' => 'https://example.com/ok',
            'failUrl' => 'https://example.com/fail',
            'TranType' => 'PreAuth',
        ];

        $hash1 = CmiHashGenerator::generate($fields, $this->storeKey, 'SHA512');
        $hash2 = CmiHashGenerator::generate($fields, $this->storeKey, 'SHA512');

        $this->assertEquals($hash1, $hash2);
        $this->assertNotEmpty($hash1);
    }

    public function test_generate_excludes_hash_field(): void
    {
        $fields = [
            'amount' => '100.00',
            'clientid' => 'MERCHANT001',
            'HASH' => 'should_be_excluded',
        ];

        $fieldsWithoutHash = [
            'amount' => '100.00',
            'clientid' => 'MERCHANT001',
        ];

        // HASH field should be excluded, so both should produce same hash
        $hash1 = CmiHashGenerator::generate($fields, $this->storeKey);
        $hash2 = CmiHashGenerator::generate($fieldsWithoutHash, $this->storeKey);

        $this->assertEquals($hash1, $hash2);
    }

    public function test_generate_excludes_tranid_and_encoding(): void
    {
        $fields = [
            'amount' => '50.00',
            'oid' => 'ORDER-002',
        ];

        $fieldsWithExcluded = [
            'amount' => '50.00',
            'oid' => 'ORDER-002',
            'TRANID' => '12345',
            'CLIENTID' => 'CID',
            'encoding' => 'UTF-8',
        ];

        $hash1 = CmiHashGenerator::generate($fields, $this->storeKey);
        $hash2 = CmiHashGenerator::generate($fieldsWithExcluded, $this->storeKey);

        $this->assertEquals($hash1, $hash2);
    }

    public function test_generate_excludes_empty_values(): void
    {
        $fields = [
            'amount' => '100.00',
            'oid' => 'ORDER-003',
            'description' => '',
            'phone' => null,
        ];

        $fieldsClean = [
            'amount' => '100.00',
            'oid' => 'ORDER-003',
        ];

        $hash1 = CmiHashGenerator::generate($fields, $this->storeKey);
        $hash2 = CmiHashGenerator::generate($fieldsClean, $this->storeKey);

        $this->assertEquals($hash1, $hash2);
    }

    public function test_generate_sorts_keys_alphabetically(): void
    {
        $fields1 = [
            'zzz' => 'last',
            'aaa' => 'first',
            'mmm' => 'middle',
        ];

        $fields2 = [
            'aaa' => 'first',
            'mmm' => 'middle',
            'zzz' => 'last',
        ];

        $hash1 = CmiHashGenerator::generate($fields1, $this->storeKey);
        $hash2 = CmiHashGenerator::generate($fields2, $this->storeKey);

        $this->assertEquals($hash1, $hash2);
    }

    public function test_verify_returns_true_for_valid_hash(): void
    {
        $fields = [
            'amount' => '100.00',
            'clientid' => 'MERCHANT001',
            'oid' => 'ORDER-001',
        ];

        $hash = CmiHashGenerator::generate($fields, $this->storeKey, 'SHA512');

        $this->assertTrue(CmiHashGenerator::verify($fields, $this->storeKey, $hash, 'SHA512'));
    }

    public function test_verify_returns_false_for_invalid_hash(): void
    {
        $fields = [
            'amount' => '100.00',
            'clientid' => 'MERCHANT001',
            'oid' => 'ORDER-001',
        ];

        $this->assertFalse(CmiHashGenerator::verify($fields, $this->storeKey, 'invalid_hash', 'SHA512'));
    }

    public function test_verify_returns_false_for_tampered_data(): void
    {
        $fields = [
            'amount' => '100.00',
            'clientid' => 'MERCHANT001',
            'oid' => 'ORDER-001',
        ];

        $hash = CmiHashGenerator::generate($fields, $this->storeKey, 'SHA512');

        // Tamper with amount
        $fields['amount'] = '200.00';

        $this->assertFalse(CmiHashGenerator::verify($fields, $this->storeKey, $hash, 'SHA512'));
    }

    public function test_sha256_produces_different_hash_than_sha512(): void
    {
        $fields = [
            'amount' => '100.00',
            'oid' => 'ORDER-001',
        ];

        $hash512 = CmiHashGenerator::generate($fields, $this->storeKey, 'SHA512');
        $hash256 = CmiHashGenerator::generate($fields, $this->storeKey, 'SHA256');

        $this->assertNotEquals($hash512, $hash256);
    }

    public function test_different_store_keys_produce_different_hashes(): void
    {
        $fields = [
            'amount' => '100.00',
            'oid' => 'ORDER-001',
        ];

        $hash1 = CmiHashGenerator::generate($fields, 'key_one');
        $hash2 = CmiHashGenerator::generate($fields, 'key_two');

        $this->assertNotEquals($hash1, $hash2);
    }
}
