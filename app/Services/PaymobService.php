<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PaymobService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('paymob.base_url');
    }

    /**
     * Local dev machines (esp. Windows/XAMPP/Laragon) often lack a valid CA
     * trust store, causing "cURL error 60: self-signed certificate in chain"
     * on every outbound HTTPS call. Only skip verification in `local` so this
     * never silently applies in staging/production.
     */
    protected function http()
    {
        return app()->environment('local')
            ? Http::withOptions(['verify' => false])
            : Http::withOptions([]);
    }

    /**
     * Step 1: exchange the secret API key for a short-lived auth token.
     */
    public function authenticate(): string
    {
        $response = $this->http()->post("{$this->baseUrl}/auth/tokens", [
            'api_key' => config('paymob.api_key'),
        ]);

        if ($response->failed() || ! $response->json('token')) {
            Log::error('Paymob auth failed', ['response' => $response->body()]);
            throw new RuntimeException('تعذر الاتصال ببوابة الدفع. حاول مرة أخرى لاحقاً.');
        }

        return $response->json('token');
    }

    /**
     * Step 2: register an order with Paymob and get their internal order ID.
     */
    public function registerOrder(string $authToken, Order $order): array
    {
        $response = $this->http()->post("{$this->baseUrl}/ecommerce/orders", [
            'auth_token' => $authToken,
            'delivery_needed' => false,
            'amount_cents' => $order->amountInCents(),
            'currency' => $order->currency,
            'merchant_order_id' => 'ORDER-'.$order->id.'-'.now()->timestamp,
            'items' => [],
        ]);

        if ($response->failed() || ! $response->json('id')) {
            Log::error('Paymob order registration failed', ['response' => $response->body()]);
            throw new RuntimeException('تعذر إنشاء طلب الدفع. حاول مرة أخرى لاحقاً.');
        }

        return $response->json();
    }

    /**
     * Step 3: request a payment key for the registered order, scoped to a
     * specific integration (card vs wallet).
     */
    public function requestPaymentKey(string $authToken, Order $order, int $paymobOrderId, User $user, string $method = 'card'): string
    {
        $integrationId = $method === 'wallet'
            ? config('paymob.integration_id_wallet')
            : config('paymob.integration_id_card');

        [$firstName, $lastName] = $this->splitName($user->name);

        $response = $this->http()->post("{$this->baseUrl}/acceptance/payment_keys", [
            'auth_token' => $authToken,
            'amount_cents' => $order->amountInCents(),
            'expiration' => 3600,
            'order_id' => $paymobOrderId,
            'currency' => $order->currency,
            'integration_id' => $integrationId,
            'billing_data' => [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $user->email,
                'phone_number' => $user->phone ?: 'NA',
                'apartment' => 'NA', 'floor' => 'NA', 'street' => 'NA', 'building' => 'NA',
                'shipping_method' => 'NA', 'postal_code' => 'NA', 'city' => 'Cairo',
                'country' => 'EG', 'state' => 'NA',
            ],
        ]);

        if ($response->failed() || ! $response->json('token')) {
            Log::error('Paymob payment key request failed', ['response' => $response->body()]);
            throw new RuntimeException('تعذر تجهيز صفحة الدفع. حاول مرة أخرى لاحقاً.');
        }

        return $response->json('token');
    }

    /**
     * Full flow: authenticate → register order → get payment key → build the
     * iframe URL the user gets redirected to.
     */
    public function getIframeUrl(Order $order, User $user, string $method = 'card'): string
    {
        $authToken = $this->authenticate();
        $paymobOrder = $this->registerOrder($authToken, $order);
        $paymentToken = $this->requestPaymentKey($authToken, $order, $paymobOrder['id'], $user, $method);

        $order->update(['paymob_order_id' => $paymobOrder['id'], 'payment_method' => $method]);

        $iframeId = config('paymob.iframe_id');

        return "{$this->baseUrl}/acceptance/iframes/{$iframeId}?payment_token={$paymentToken}";
    }

    /**
     * Verify the HMAC Paymob sends on both the browser callback and the
     * server-to-server webhook, so we know the request genuinely came from
     * Paymob and wasn't spoofed. Field order below is fixed by Paymob's docs
     * — do not reorder it.
     */
    public function verifyHmac(array $transaction, ?string $hmac): bool
    {
        if (! $hmac || ! config('paymob.hmac_secret')) {
            return false;
        }

        $fields = [
            'amount_cents', 'created_at', 'currency', 'error_occured', 'has_parent_transaction',
            'id', 'integration_id', 'is_3d_secure', 'is_auth', 'is_capture', 'is_refunded',
            'is_standalone_payment', 'is_voided', 'order.id', 'owner', 'pending',
            'source_data.pan', 'source_data.sub_type', 'source_data.type', 'success',
        ];

        $concatenated = '';
        foreach ($fields as $field) {
            $concatenated .= $this->extractField($transaction, $field);
        }

        $computed = hash_hmac('sha512', $concatenated, config('paymob.hmac_secret'));

        return hash_equals($computed, strtolower($hmac));
    }

    protected function extractField(array $data, string $dottedKey): string
    {
        $value = data_get($data, $dottedKey);

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        return (string) ($value ?? '');
    }

    protected function splitName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName), 2);

        return [$parts[0] ?? 'Student', $parts[1] ?? 'Student'];
    }
}
