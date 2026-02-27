<?php

namespace Alouspike\CmiPayment\Http\Middleware;

use Alouspike\CmiPayment\CmiHashGenerator;
use Alouspike\CmiPayment\Exceptions\InvalidHashException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyCmiHash
{
    /**
     * Handle an incoming request.
     *
     * @throws InvalidHashException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $data = $request->all();
        $hash = $data['HASH'] ?? null;

        if (empty($hash)) {
            throw new InvalidHashException('Missing HASH parameter in CMI callback.');
        }

        $storeKey = config('cmi.store_key', '');
        $algorithm = $data['hashAlgorithm'] ?? config('cmi.hash_algorithm', 'SHA512');

        if (!CmiHashGenerator::verify($data, $storeKey, $hash, $algorithm)) {
            throw new InvalidHashException();
        }

        return $next($request);
    }
}
