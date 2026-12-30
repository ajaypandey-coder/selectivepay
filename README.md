# SelectivePay — White-Label Payment Gateway Wrapper

**SelectivePay** is a Laravel-based white-label payment gateway middleware and admin portal that abstracts **ValorPay** behind unified, secure, SelectivePay-branded APIs. Clients interact exclusively with SelectivePay endpoints, tokens, and identifiers, while ValorPay credentials and processor interactions remain encrypted and hidden on the backend.

---

## Key Features

- **Complete White-Label Abstraction:** Clients never see ValorPay URLs, credentials, or raw processor errors. All responses return `"provider": "selective_pay"` with SelectivePay-generated UUIDs.
- **Multi-Layer API Security:**
  - **Laravel Sanctum** Bearer token authentication with granular scopes (`payments:create`, `payments:authorize`, `payments:read`, `payments:capture`, `payments:void`, `payments:refund`).
  - **HMAC-SHA256** request signing (`X-SP-Timestamp`, `X-SP-Nonce`, `X-SP-Signature`) with a 300-second timestamp window and nonce replay protection.
  - **IP Whitelisting** per partner and **Rate Limiting** (`throttle`).
  - **Idempotency-Key** enforcement on all payment mutations to prevent duplicate charges.
- **AES-256 Database Encryption:** Sensitive partner, merchant, payment, and idempotency columns (`email`, `phone`, `webhook_url`, `allowed_ips`, `hmac_secret`, `webhook_secret`, `valor_appid`, `valor_appkey`, `valor_epi`, `valor_channel_id`, `valor_txn_id`, `response_body`) are encrypted at rest, with an `email_hash` blind index for uniqueness checks.
- **Full Payment Lifecycle:** Supports `Sale`, `Authorize`, `Status Inquiry`, `Capture`, `Void`, and `Refund` (full and partial) with strict state validation.
- **Local Mock Mode:** Built-in `VALOR_MOCK=true` mode enables complete end-to-end testing without live ValorPay sandbox keys.
- **Web Portal & Admin Panel:**
  - Session-based web login (`/login`, `/dashboard`) linked via `users.partner_id`.
  - Server-side AJAX DataTable for user/partner management with search, click-to-copy keys, ValorPay key configuration, and `SoftDeletes` for merchants and users.

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 11/12, Laravel Sanctum
- **Database:** MySQL (`valorpay_db`)
- **Frontend (Admin/Web):** Blade, Bootstrap 4, jQuery DataTables (Server-Side AJAX), SweetAlert2, Font Awesome
- **Local Server:** Laragon (`https://rundoo-valorpay-api.local`) or `php artisan serve`

---

## Local Setup & Installation

1. **Clone the repository and install dependencies:**
   ```bash
   composer install
   ```

2. **Configure environment variables:**
   Copy `.env.example` to `.env`, generate the app key, and configure your database and SelectivePay settings:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Add the following variables to `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=valorpay_db
   DB_USERNAME=root
   DB_PASSWORD=

   SELECTIVE_PAY_REQUIRE_HMAC=true
   SELECTIVE_PAY_ADMIN_KEY=your_admin_secret_key

   # Set VALOR_MOCK=false when switching to ValorPay Staging/Production
   VALOR_MOCK=true
   VALOR_BASE_URL=https://securelink-staging.valorpaytech.com
   VALOR_APP_ID=
   VALOR_APP_KEY=
   VALOR_EPI=
   ```

3. **Run database migrations and clear cache:**
   ```bash
   php artisan migrate
   php artisan optimize:clear
   ```

4. **Start the local server:**
   ```bash
   php artisan serve
   ```
   Or access via Laragon virtual host: `https://rundoo-valorpay-api.local`

---

## How Key Mapping Works

1. **Registration (`/api/v1/selective-pay/partners/register`):**
   - Creates a `Partner`, a linked `User` (for web login), and a default `Merchant` (`public_uuid`).
   - Returns SelectivePay wrapper credentials to the client: `api_token`, `hmac_secret`, `webhook_secret`, `key_id`, and `merchant_reference`.
   - Real ValorPay credentials (`valor_appid`, `valor_appkey`, `valor_epi`, `valor_channel_id`) remain `null` until configured by Admin.
2. **Admin Configuration (`/admin/users/{id}/edit`):**
   - Admin enters the actual ValorPay credentials for the merchant, which are stored AES-256 encrypted in the `merchants` table.
3. **Payment Execution:**
   - The client sends their Bearer `api_token`, HMAC signature, and `merchant_reference` (UUID).
   - The backend authenticates the partner, looks up the encrypted ValorPay credentials for that `merchant_reference`, and processes the transaction through `ValorGatewayService`.

---

## API Endpoints

Base prefix: `/api/v1/selective-pay`

### Onboarding & Partner Profile

| Method | Endpoint | Auth | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/partners/register` | Public (rate-limited) | Register partner, login user, and default merchant |
| `GET` | `/partner/profile` | Bearer + HMAC | Retrieve partner profile and linked store references |
| `PATCH` | `/partner/profile` | Bearer + HMAC | Update partner profile, callback URL, and whitelisted IPs |
| `POST` | `/partner/rotate-keys` | Bearer + HMAC | Rotate `hmac_secret` and `webhook_secret` |

### Payment Operations

| Method | Endpoint | Required Scope | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/payments/sale` | `payments:create` | Immediate charge (returns `201` on approval, `402` on decline) |
| `POST` | `/payments/authorize` | `payments:authorize` | Place an authorization hold for later capture |
| `GET` | `/payments/{payment_id}` | `payments:read` | Fetch payment status and details |
| `POST` | `/payments/{payment_id}/capture` | `payments:capture` | Capture full or partial authorized amount |
| `POST` | `/payments/{payment_id}/void` | `payments:void` | Cancel an authorized or un-refunded payment |
| `POST` | `/payments/{payment_id}/refund` | `payments:refund` | Issue a full or partial refund |

---

## Request Signing (HMAC-SHA256)

Every protected API request requires these headers:
- `Authorization: Bearer <api_token>`
- `X-SP-Timestamp: <unix_timestamp_seconds>`
- `X-SP-Nonce: <random_unique_16_to_128_char_string>`
- `X-SP-Signature: <lowercase_hmac_sha256_hex>`
- `Idempotency-Key: <unique_key_per_mutation>` *(required on `POST` mutations)*

Canonical string format:
```text
UPPERCASE_METHOD
PATH_WITHOUT_QUERY
TIMESTAMP
NONCE
HEX_SHA256_RAW_BODY
```

Example (PHP):
```php
// Build canonical string and sign with partner hmac_secret
$canonical = "POST\n/api/v1/selective-pay/payments/sale\n{$timestamp}\n{$nonce}\n" . hash('sha256', $rawBody);
$signature = hash_hmac('sha256', $canonical, $hmacSecret);
```

---

## Web & Admin Routes (`routes/web.php`)

- `GET /login` & `POST /login` — Client web session login (`Auth::attempt`).
- `GET /dashboard` — Client dashboard displaying `Partner Key ID`, `Merchant References`, and recent payments.
- `GET /admin/users` — Server-side AJAX DataTable listing partners, merchant references, Valor configuration status, and copy actions.
- `GET /admin/users/{id}/edit` & `PUT /admin/users/{id}` — Edit user/partner details and configure encrypted ValorPay keys.
- `DELETE /admin/users/{id}` & `DELETE /admin/merchants/{id}` — Soft delete users and merchants while preserving historical payment records.

---

## Security & Compliance Notes

- **Protect `APP_KEY`:** Never commit `.env` or lose your `APP_KEY`, as Laravel requires it to decrypt stored credentials and partner fields.
- **No Raw Card Data:** Raw PAN, CVV, PIN, and track data must never be sent to or stored by this application; always use provider tokens (`payment_token`) or Valor Connect terminals.
- **Mock Testing Hint:** In `VALOR_MOCK=true` mode, sending `amount_minor: 40200` simulates a processor decline (`402`).
- **Production SSL:** Always enforce HTTPS in production and never disable SSL certificate verification outside local `.local` test scripts.