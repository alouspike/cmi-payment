# CMI Payment Gateway for Laravel

[![Latest Version](https://img.shields.io/packagist/v/alouspike/cmi-payment.svg?style=flat-square)](https://packagist.org/packages/alouspike/cmi-payment)
[![Total Downloads](https://img.shields.io/packagist/dt/alouspike/cmi-payment.svg?style=flat-square)](https://packagist.org/packages/alouspike/cmi-payment)
[![License](https://img.shields.io/packagist/l/alouspike/cmi-payment.svg?style=flat-square)](LICENSE)
[![PHP Version](https://img.shields.io/packagist/php-v/alouspike/cmi-payment.svg?style=flat-square)](https://packagist.org/packages/alouspike/cmi-payment)

Laravel package for **CMI (Centre Monétique Interbancaire)** — the Moroccan banking payment gateway.

Package Laravel pour l'intégration de la passerelle de paiement **CMI** — la solution de paiement bancaire marocaine.

---

## Features / Fonctionnalités

- Fluent API for easy payment initiation / API fluide pour initier les paiements
- Secure HMAC hash generation & verification / Génération et vérification sécurisée du hash HMAC
- Multi-tenant support (SaaS) / Support multi-boutiques
- Laravel Events integration / Intégration des événements Laravel
- Transaction logging in database / Journalisation des transactions en BDD
- Built-in callback controller / Contrôleur de callback intégré
- Blade redirect view with auto-submit / Vue Blade de redirection avec auto-submit
- Artisan test command / Commande Artisan de test
- Zero external dependencies / Zéro dépendance externe

## Requirements / Prérequis

- PHP 8.1+
- Laravel 10, 11, or 12

## Installation

```bash
composer require alouspike/cmi-payment
```

The package auto-discovers itself. No need to manually register the service provider.

Le package se découvre automatiquement. Pas besoin d'enregistrer manuellement le service provider.

### Publish Configuration / Publier la configuration

```bash
php artisan vendor:publish --tag=cmi-config
```

### Publish & Run Migrations / Publier et exécuter les migrations

```bash
php artisan vendor:publish --tag=cmi-migrations
php artisan migrate
```

### Publish Views (optional) / Publier les vues (optionnel)

```bash
php artisan vendor:publish --tag=cmi-views
```

## Configuration

Add these variables to your `.env` file / Ajoutez ces variables à votre fichier `.env` :

```env
CMI_CLIENT_ID=your_merchant_id
CMI_STORE_KEY=your_secret_store_key
CMI_OK_URL=https://yoursite.com/payment/success
CMI_FAIL_URL=https://yoursite.com/payment/failed
CMI_SHOP_URL=https://yoursite.com
CMI_CALLBACK_URL=https://yoursite.com/cmi/callback
CMI_SANDBOX=true
CMI_HASH_ALGORITHM=SHA512
CMI_CURRENCY=504
CMI_LANG=fr
CMI_STORE_TRANSACTIONS=true
```

### Full config options / Options complètes

| Parameter | Default | Description |
|-----------|---------|-------------|
| `CMI_CLIENT_ID` | `''` | Merchant ID provided by CMI / ID marchand fourni par CMI |
| `CMI_STORE_KEY` | `''` | Secret key for hash generation / Clé secrète pour la génération du hash |
| `CMI_BASE_URI` | `testpayment.cmi.co.ma/...` | Gateway URL / URL de la passerelle |
| `CMI_OK_URL` | `''` | Success redirect URL / URL de redirection succès |
| `CMI_FAIL_URL` | `''` | Failure redirect URL / URL de redirection échec |
| `CMI_SHOP_URL` | `''` | Shop URL / URL de la boutique |
| `CMI_CALLBACK_URL` | `''` | Server callback URL / URL de callback serveur |
| `CMI_CURRENCY` | `504` | Default currency (504=MAD) / Devise par défaut |
| `CMI_LANG` | `fr` | Default language / Langue par défaut |
| `CMI_AUTO_REDIRECT` | `true` | Auto redirect after payment / Redirection auto après paiement |
| `CMI_SESSION_TIMEOUT` | `1800` | Session timeout in seconds / Timeout de session en secondes |
| `CMI_HASH_ALGORITHM` | `SHA512` | Hash algorithm (SHA512 or SHA256) / Algorithme de hash |
| `CMI_STORE_TRANSACTIONS` | `true` | Log transactions to DB / Journaliser les transactions en BDD |
| `CMI_SANDBOX` | `true` | Sandbox mode / Mode sandbox |
| `CMI_ROUTE_PREFIX` | `cmi` | Route prefix / Préfixe des routes |

### Production URL / URL de production

For production, update / Pour la production, modifiez :

```env
CMI_BASE_URI=https://payment.cmi.co.ma/fim/est3Dgate
CMI_SANDBOX=false
```

## Usage / Utilisation

### Simple Payment / Paiement simple

```php
use Cmi;

// In your controller / Dans votre contrôleur
public function pay()
{
    return Cmi::amount(150.00)
        ->orderId('CMD-001')
        ->email('client@email.com')
        ->pay();
}
```

### Advanced Payment / Paiement avancé

```php
use Cmi;
use Alouspike\CmiPayment\Enums\Currency;
use Alouspike\CmiPayment\Enums\Language;

return Cmi::amount(250.50)
    ->orderId('CMD-002')
    ->customerName('Ahmed Alami')
    ->email('ahmed@email.com')
    ->phone('0661000000')
    ->currency(Currency::MAD)
    ->lang(Language::FR)
    ->description('Achat en ligne #002')
    ->billingAddress('123 Rue Hassan II', 'Casablanca', 'MA')
    ->sessionTimeout(600)
    ->autoRedirect(true)
    ->okUrl('https://mysite.com/custom/success')
    ->failUrl('https://mysite.com/custom/fail')
    ->extraData(['custom_field' => 'value'])
    ->pay();
```

### Multi-Tenant / Multi-Boutiques (SaaS)

```php
return Cmi::useCredentials(
    clientId: $shop->cmi_client_id,
    storeKey: $shop->cmi_store_key,
)->amount(100.00)
  ->orderId('CMD-003')
  ->email('test@test.com')
  ->pay();
```

## Handling Callbacks / Gestion des callbacks

### Automatic (Built-in Controller) / Automatique (Contrôleur intégré)

The package automatically registers a `POST /cmi/callback` route that handles hash verification, transaction updates, and event dispatching.

Le package enregistre automatiquement une route `POST /cmi/callback` qui gère la vérification du hash, la mise à jour des transactions et le dispatch des événements.

### Using the Trait / Utilisation du Trait

In your controller, use the `CmiGateway` trait to handle OK/Fail redirects:

```php
use Alouspike\CmiPayment\Traits\CmiGateway;
use Alouspike\CmiPayment\CmiPaymentResponse;

class PaymentController extends Controller
{
    use CmiGateway;

    protected function onCmiPaymentSuccess(CmiPaymentResponse $response)
    {
        $orderId = $response->getOrderId();
        // Update your order, notify the user...
        return redirect()->route('orders.show', $orderId)
            ->with('success', 'Paiement effectué avec succès !');
    }

    protected function onCmiPaymentFailed(CmiPaymentResponse $response)
    {
        return redirect()->route('checkout')
            ->with('error', 'Le paiement a échoué. Veuillez réessayer.');
    }
}
```

Then in your routes / Puis dans vos routes :

```php
Route::post('/payment/success', [PaymentController::class, 'cmiOk']);
Route::post('/payment/failed', [PaymentController::class, 'cmiFail']);
```

### Manual Hash Verification / Vérification manuelle du hash

```php
use Cmi;

if (Cmi::verifyHash($request->all())) {
    // Hash is valid
}
```

## Events / Événements

The package dispatches the following events / Le package dispatch les événements suivants :

| Event | When / Quand |
|-------|------|
| `CmiCallbackReceived` | Every callback received / Chaque callback reçu |
| `CmiPaymentSucceeded` | `ProcReturnCode === '00'` |
| `CmiPaymentFailed` | Payment failed / Paiement échoué |

### Listening to Events / Écouter les événements

```php
// In EventServiceProvider or using Event::listen
use Alouspike\CmiPayment\Events\CmiPaymentSucceeded;
use Alouspike\CmiPayment\Events\CmiPaymentFailed;

Event::listen(CmiPaymentSucceeded::class, function ($event) {
    $response = $event->response;
    $orderId = $response->getOrderId();
    $amount = $response->getAmount();
    // Send confirmation email, update order status...
});

Event::listen(CmiPaymentFailed::class, function ($event) {
    $response = $event->response;
    // Log failure, notify admin...
});
```

## CmiPaymentResponse Methods / Méthodes de CmiPaymentResponse

| Method | Returns | Description |
|--------|---------|-------------|
| `isSuccessful()` | `bool` | Whether payment succeeded |
| `isFailed()` | `bool` | Whether payment failed |
| `getOrderId()` | `?string` | Order ID |
| `getAmount()` | `?string` | Payment amount |
| `getProcReturnCode()` | `?string` | CMI return code |
| `getAuthCode()` | `?string` | Authorization code |
| `getTransId()` | `?string` | Transaction ID |
| `getCardBrand()` | `?string` | Card brand (Visa, MC...) |
| `getMaskedPan()` | `?string` | Masked card number |
| `getClientIp()` | `?string` | Client IP address |
| `getStatus()` | `string` | Status: approved/declined/error |
| `getErrMsg()` | `?string` | Error message if any |
| `toArray()` | `array` | Full response data |

## Artisan Command / Commande Artisan

```bash
php artisan cmi:test
```

Verifies your CMI configuration and shows an example payment code.

Vérifie votre configuration CMI et affiche un exemple de code de paiement.

## Test Cards / Cartes de test

Use these cards in sandbox mode / Utilisez ces cartes en mode sandbox :

| Card Type | Number | Expiry | CVV |
|-----------|--------|--------|-----|
| Visa | `4000 0000 0000 0002` | Any future date | Any 3 digits |
| Mastercard | `5200 0000 0000 0007` | Any future date | Any 3 digits |
| Visa (3DS) | `4000 0000 0000 0051` | Any future date | Any 3 digits |

> **Note:** Test card numbers may vary depending on your CMI contract. Contact CMI support for the exact test credentials.
>
> **Note :** Les numéros de cartes de test peuvent varier selon votre contrat CMI. Contactez le support CMI pour les identifiants de test exacts.

## Troubleshooting / Dépannage

### "Invalid hash" errors / Erreurs "Hash invalide"

- Verify `CMI_STORE_KEY` matches exactly what CMI provided
- Ensure `CMI_HASH_ALGORITHM` matches your CMI configuration (SHA512 or SHA256)
- Check that your callback URL is accessible from the internet (CMI sends server-to-server requests)

### Callback not received / Callback non reçu

- The callback URL must be publicly accessible (not localhost)
- Ensure your firewall allows POST requests from CMI servers
- Check that the route `cmi/callback` is not blocked by middleware

### CSRF Token Mismatch / Token CSRF invalide

The package automatically excludes CMI routes from CSRF verification. If you still encounter issues, ensure the package routes are loaded correctly.

### Transaction not saved / Transaction non sauvegardée

- Ensure you've run `php artisan migrate`
- Check that `CMI_STORE_TRANSACTIONS=true` in your `.env`

## Security / Sécurité

- All callback data is verified using HMAC hash before processing
- The store key is never exposed in forms or client-side code
- Transaction data is validated server-side
- The `VerifyCmiHash` middleware can be applied to any route for additional security
- CSRF protection is maintained on all non-CMI routes

## License

MIT License. See [LICENSE](LICENSE) for more information.
