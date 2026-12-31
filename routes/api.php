<?PHP

use App\Http\Controllers\Api\V1\PartnerController;
use App\Http\Controllers\Api\V1\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Internal\ValorWebhookController;


// Public/Onboarding registration route
Route::prefix('v1/selective-pay')
    ->middleware('throttle:10,1')
    ->group(function () {
        Route::post('/partners/register', [PartnerController::class, 'register']);
    });

// Protected Client APIs (Bearer Token + IP Whitelist + HMAC Signature)
Route::prefix('v1/selective-pay')
    ->middleware(['auth:sanctum', 'throttle:60,1'])
    ->group(function () {

        // Client self-update & dummy secret rotation
        Route::patch('/partner/profile', [PartnerController::class, 'updateProfile'])
            ->middleware('sp.auth');

        Route::post('/partner/rotate-keys', [PartnerController::class, 'rotateKeys'])
            ->middleware('sp.auth');

        // Payment endpoints
        Route::post('/payments/sale', [PaymentController::class, 'sale'])
            ->middleware('sp.auth:payments:create');

        Route::post('/payments/authorize', [PaymentController::class, 'authorizePayment'])
            ->middleware('sp.auth:payments:authorize');

        Route::get('/payments/{payment_id}', [PaymentController::class, 'show'])
            ->middleware('sp.auth:payments:read');

        Route::post('/payments/{payment_id}/capture', [PaymentController::class, 'capture'])
            ->middleware('sp.auth:payments:capture');

        Route::post('/payments/{payment_id}/void', [PaymentController::class, 'void'])
            ->middleware('sp.auth:payments:void');

        Route::post('/payments/{payment_id}/refund', [PaymentController::class, 'refund'])
            ->middleware('sp.auth:payments:refund');

        Route::get('/partner/profile', [PartnerController::class, 'getProfile'])
            ->middleware('sp.auth');
    });


// Internal processor webhook endpoint (hidden from clients)
Route::post('/internal/webhooks/valor', [ValorWebhookController::class, 'handle'])
    ->middleware('throttle:120,1');
