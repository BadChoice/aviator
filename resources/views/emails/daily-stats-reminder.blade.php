<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resum diari de vendes</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; padding: 30px; border-radius: 8px;">
        <h1 style="color: #1a1a1a; margin-top: 0;">📊 Resum diari — {{ $date }}</h1>
        
        <p style="font-size: 16px; margin-bottom: 20px;">
            Hola,
        </p>
        
        <p style="font-size: 16px; margin-bottom: 20px;">
            Aquest és el resum de les dades disponibles per al dia indicat.
        </p>

        <h2>App Store</h2>
        @if (count($appStoreSales))
            <table style="width: 100%; border-collapse: collapse;">
                <thead><tr><th align="left">Joc</th><th align="right">Unitats</th><th align="right">Proceeds</th></tr></thead>
                <tbody>
                @foreach ($appStoreSales as $sale)
                    <tr><td style="padding: 6px 0;">{{ $sale['title'] }}</td><td align="right">{{ number_format($sale['units']) }}</td><td align="right">{{ number_format($sale['proceeds'], 2) }} {{ $sale['currency'] }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p>No hi ha vendes d'App Store sincronitzades per a aquest dia.</p>
        @endif

        @if ($steamSales)
            <h2>Steam</h2>
            @if ($steamSales['error'])
                <p>No s'han pogut obtenir les vendes de Steam: {{ $steamSales['error'] }}</p>
            @elseif (count($steamSales['rows']))
                <table style="width: 100%; border-collapse: collapse;"><thead><tr><th align="left">Joc / paquet</th><th align="right">Unitats netes</th></tr></thead><tbody>
                @foreach ($steamSales['rows'] as $sale)
                    <tr><td style="padding: 6px 0;">{{ $sale['name'] }}</td><td align="right">{{ number_format($sale['units']) }}</td></tr>
                @endforeach
                </tbody></table>
            @else
                <p>No hi ha vendes de Steam per a aquest dia.</p>
            @endif
        @endif

        @if ($steamReviews)
            <h2>Reviews de Steam</h2>
            @if ($steamReviews['error'])
                <p>No s'han pogut obtenir les reviews: {{ $steamReviews['error'] }}</p>
            @else
                <p>{{ number_format($steamReviews['positive']) }} positives · {{ number_format($steamReviews['negative']) }} negatives</p>
                @foreach ($steamReviews['reviews'] as $review)
                    <p style="border-left: 3px solid {{ $review['recommended'] ? '#22c55e' : '#ef4444' }}; padding-left: 10px;"><strong>{{ $review['recommended'] ? 'Recomana' : 'No recomana' }}</strong><br>{{ $review['text'] }}</p>
                @endforeach
            @endif
        @endif
        
        <p style="font-size: 14px; color: #666; margin-top: 30px; margin-bottom: 0;">
            Salutacions,<br>
            Aviator
        </p>
    </div>
</body>
</html>

