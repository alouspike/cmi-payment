<?php

namespace Alouspike\CmiPayment\Facades;

use Alouspike\CmiPayment\CmiClient;
use Alouspike\CmiPayment\Enums\Currency;
use Alouspike\CmiPayment\Enums\Language;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Facade;

/**
 * @method static CmiClient amount(float $amount)
 * @method static CmiClient orderId(string $orderId)
 * @method static CmiClient email(string $email)
 * @method static CmiClient customerName(string $name)
 * @method static CmiClient phone(string $phone)
 * @method static CmiClient currency(Currency|string $currency)
 * @method static CmiClient lang(Language|string $lang)
 * @method static CmiClient description(string $description)
 * @method static CmiClient billingAddress(string $street, string $city, string $country)
 * @method static CmiClient sessionTimeout(int $seconds)
 * @method static CmiClient autoRedirect(bool $value)
 * @method static CmiClient okUrl(string $url)
 * @method static CmiClient failUrl(string $url)
 * @method static CmiClient shopUrl(string $url)
 * @method static CmiClient callbackUrl(string $url)
 * @method static CmiClient extraData(array $data)
 * @method static CmiClient useCredentials(string $clientId, string $storeKey)
 * @method static Response pay()
 * @method static bool verifyHash(array $requestData, ?string $storeKey = null)
 * @method static CmiClient reset()
 *
 * @see \Alouspike\CmiPayment\CmiClient
 */
class Cmi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CmiClient::class;
    }
}
