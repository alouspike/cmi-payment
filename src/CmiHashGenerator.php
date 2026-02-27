<?php

namespace Alouspike\CmiPayment;

class CmiHashGenerator
{
    /**
     * Fields excluded from hash calculation per CMI protocol.
     */
    private const EXCLUDED_FIELDS = [
        'HASH',
        'TRANID',
        'CLIENTID',
        'encoding',
        'hashAlgorithm',
    ];

    /**
     * Generate the hash for a payment request.
     *
     * Sorts fields alphabetically by key, concatenates non-empty values
     * with pipe separator, prepends the store key, and hashes with HMAC.
     */
    public static function generate(array $fields, string $storeKey, string $algorithm = 'SHA512'): string
    {
        $hashableFields = self::getHashableFields($fields);

        // Sort by key alphabetically (case-insensitive)
        uksort($hashableFields, 'strcasecmp');

        // Concatenate values with pipe separator
        $hashValue = implode('|', array_values($hashableFields));

        // Prepend store key with pipe
        $hashValue = $storeKey . '|' . $hashValue;

        // Generate HMAC hash
        $algo = strtolower($algorithm) === 'sha256' ? 'sha256' : 'sha512';

        return base64_encode(pack('H*', hash_hmac($algo, $hashValue, $storeKey)));
    }

    /**
     * Verify the hash received from CMI callback.
     */
    public static function verify(array $fields, string $storeKey, string $receivedHash, string $algorithm = 'SHA512'): bool
    {
        $calculatedHash = self::generate($fields, $storeKey, $algorithm);

        return hash_equals($calculatedHash, $receivedHash);
    }

    /**
     * Filter out excluded fields and empty values.
     */
    private static function getHashableFields(array $fields): array
    {
        $filtered = [];

        foreach ($fields as $key => $value) {
            if (in_array($key, self::EXCLUDED_FIELDS, true)) {
                continue;
            }

            if ($value === '' || $value === null) {
                continue;
            }

            $filtered[$key] = (string) $value;
        }

        return $filtered;
    }
}
