<?php

namespace Alouspike\CmiPayment\Traits;

use Alouspike\CmiPayment\CmiPaymentResponse;
use Alouspike\CmiPayment\Facades\Cmi;
use Illuminate\Http\Request;

trait CmiGateway
{
    /**
     * Handle the CMI OK redirect in your controller.
     *
     * Override this method to customize the success behavior.
     */
    protected function onCmiPaymentSuccess(CmiPaymentResponse $response)
    {
        return redirect('/')->with('success', 'Payment completed successfully.');
    }

    /**
     * Handle the CMI Fail redirect in your controller.
     *
     * Override this method to customize the failure behavior.
     */
    protected function onCmiPaymentFailed(CmiPaymentResponse $response)
    {
        return redirect('/')->with('error', 'Payment failed. Please try again.');
    }

    /**
     * Process the CMI OK redirect.
     */
    public function cmiOk(Request $request)
    {
        $response = new CmiPaymentResponse($request->all());

        return $this->onCmiPaymentSuccess($response);
    }

    /**
     * Process the CMI Fail redirect.
     */
    public function cmiFail(Request $request)
    {
        $response = new CmiPaymentResponse($request->all());

        return $this->onCmiPaymentFailed($response);
    }

    /**
     * Verify a CMI callback hash manually.
     */
    protected function verifyCmiHash(Request $request): bool
    {
        return Cmi::verifyHash($request->all());
    }
}
