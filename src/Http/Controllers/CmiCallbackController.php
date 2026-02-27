<?php

namespace Alouspike\CmiPayment\Http\Controllers;

use Alouspike\CmiPayment\CmiHashGenerator;
use Alouspike\CmiPayment\CmiPaymentResponse;
use Alouspike\CmiPayment\Events\CmiCallbackReceived;
use Alouspike\CmiPayment\Events\CmiPaymentFailed;
use Alouspike\CmiPayment\Events\CmiPaymentSucceeded;
use Alouspike\CmiPayment\Exceptions\InvalidHashException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CmiCallbackController extends Controller
{
    /**
     * Handle the CMI server-to-server callback.
     */
    public function callback(Request $request)
    {
        $data = $request->all();
        $response = new CmiPaymentResponse($data);

        // Dispatch generic callback event
        event(new CmiCallbackReceived($response));

        // Verify hash
        $hash = $data['HASH'] ?? null;
        $storeKey = config('cmi.store_key', '');
        $algorithm = $data['hashAlgorithm'] ?? config('cmi.hash_algorithm', 'SHA512');

        if (empty($hash) || !CmiHashGenerator::verify($data, $storeKey, $hash, $algorithm)) {
            throw new InvalidHashException();
        }

        // Update transaction in database if enabled
        if (config('cmi.store_transactions', true)) {
            $this->updateTransaction($data, $response);
        }

        // Dispatch specific events
        if ($response->isSuccessful()) {
            event(new CmiPaymentSucceeded($response));
        } else {
            event(new CmiPaymentFailed($response));
        }

        // CMI requires exactly "ACTION=POSTAUTH" as response for successful processing
        return response('ACTION=POSTAUTH', 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * Handle the OK redirect (browser redirect after successful payment).
     */
    public function ok(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'order_id' => $request->input('oid'),
            'data' => $request->all(),
        ]);
    }

    /**
     * Handle the Fail redirect (browser redirect after failed payment).
     */
    public function fail(Request $request)
    {
        return response()->json([
            'status' => 'failed',
            'order_id' => $request->input('oid'),
            'data' => $request->all(),
        ]);
    }

    /**
     * Update the transaction record in the database.
     */
    private function updateTransaction(array $data, CmiPaymentResponse $response): void
    {
        try {
            $orderId = $response->getOrderId();
            if (!$orderId) {
                return;
            }

            $model = config('cmi.transaction_model', \Alouspike\CmiPayment\Models\CmiTransaction::class);
            $transaction = $model::where('oid', $orderId)->first();

            if ($transaction) {
                $transaction->update([
                    'status' => $response->getStatus(),
                    'proc_return_code' => $response->getProcReturnCode(),
                    'auth_code' => $response->getAuthCode(),
                    'trans_id' => $response->getTransId(),
                    'client_ip' => $response->getClientIp(),
                    'card_brand' => $response->getCardBrand(),
                    'masked_pan' => $response->getMaskedPan(),
                    'raw_response' => $data,
                ]);
            } else {
                $model::create([
                    'oid' => $orderId,
                    'amount' => $response->getAmount(),
                    'currency' => $response->getCurrency(),
                    'status' => $response->getStatus(),
                    'proc_return_code' => $response->getProcReturnCode(),
                    'auth_code' => $response->getAuthCode(),
                    'trans_id' => $response->getTransId(),
                    'client_ip' => $response->getClientIp(),
                    'card_brand' => $response->getCardBrand(),
                    'masked_pan' => $response->getMaskedPan(),
                    'raw_response' => $data,
                ]);
            }
        } catch (\Throwable) {
            // Silently fail if table doesn't exist
        }
    }
}
