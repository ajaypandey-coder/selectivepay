<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Link Unavailable | Steepleton Tire Company</title>
    <link href="{{ asset('assets/css/bootstrap/css/bootstrap5.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="mx-auto card shadow-sm" style="max-width: 620px;">
            <div class="card-body p-4 p-md-5 text-center">
                <h1 class="h3 mb-3">Payment Link Unavailable</h1>
                <p class="mb-4">This payment link is no longer active. The invoice may already be paid or its status may have changed.</p>
                <a href="{{ route('invoice-payment') }}" class="btn btn-primary">Return to Invoice Search</a>
            </div>
        </div>
    </main>
</body>
</html>
