# Journal des modifications

Toutes les modifications notables de ce projet seront documentées dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/),
et ce projet adhère au [Versionnement Sémantique](https://semver.org/lang/fr/).

## [1.0.0] - 2026-02-27

### Ajouté

- API fluide pour initier les paiements (`Cmi::amount()->orderId()->pay()`)
- Génération et vérification sécurisée du hash HMAC (SHA512 / SHA256)
- Support multi-boutiques (SaaS) via `Cmi::useCredentials()`
- Événements Laravel : `CmiCallbackReceived`, `CmiPaymentSucceeded`, `CmiPaymentFailed`
- Journalisation des transactions en base de données
- Contrôleur de callback intégré (`POST /cmi/callback`)
- Trait `CmiGateway` pour gérer les redirections OK/Fail
- Vue Blade de redirection avec auto-submit
- Middleware `VerifyCmiHash` pour la vérification du hash
- Exclusion automatique des routes CMI de la vérification CSRF
- Commande Artisan `cmi:test` pour vérifier la configuration
- Objet `CmiPaymentResponse` avec méthodes d'accès aux données de la réponse
- Support des devises via l'enum `Currency` (MAD, USD, EUR)
- Support des langues via l'enum `Language` (FR, EN, AR)
- Mode sandbox pour les tests
- Configuration publiable via `vendor:publish`
- Migrations publiables pour la table des transactions
- Documentation complète en français
