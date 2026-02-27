<?php

namespace Alouspike\CmiPayment\Events;

use Alouspike\CmiPayment\CmiPaymentResponse;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CmiCallbackReceived
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly CmiPaymentResponse $response,
    ) {
    }
}
