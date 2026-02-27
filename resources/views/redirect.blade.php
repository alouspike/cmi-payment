<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirection vers la page de paiement...</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f8f9fa;
            color: #333;
        }
        .container {
            text-align: center;
            padding: 2rem;
        }
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e9ecef;
            border-top: 4px solid #007bff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 1.5rem;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        h2 { font-size: 1.25rem; font-weight: 500; margin-bottom: 0.5rem; }
        p { font-size: 0.875rem; color: #6c757d; }
        noscript {
            display: block;
            margin-top: 1rem;
        }
        noscript button {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 0.75rem 2rem;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
        }
        noscript button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="spinner"></div>
        <h2>Redirection vers la page de paiement...</h2>
        <p>Veuillez patienter, ne fermez pas cette page.</p>

        <form id="cmi-payment-form" action="{{ $gatewayUrl }}" method="POST">
            @foreach($fields as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <noscript>
                <p>JavaScript est désactivé. Cliquez sur le bouton ci-dessous pour continuer.</p>
                <button type="submit">Procéder au paiement</button>
            </noscript>
        </form>
    </div>

    <script>
        document.getElementById('cmi-payment-form').submit();
    </script>
</body>
</html>
