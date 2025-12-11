<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\BasePaymentGateway;
use App\Contracts\HttpClientInterface;
use App\DTOs\KhaltiVerifyResponse;
use App\Models\KhaltiLog;
use Illuminate\Http\RedirectResponse;

class KhaltiPaymentGateway extends BasePaymentGateway
{
    public string $baseUrl;

    public array $headers;

    public function __construct(HttpClientInterface $httpClient)
    {
        parent::__construct($httpClient);

        $this->baseUrl = config('services.payment.khalti.url');
        $this->headers = [
            'Authorization: key '.config('services.payment.khalti.key'),
        ];
    }

    public function payment(array $payload): RedirectResponse
    {
        $url = $this->baseUrl.'epayment/initiate/';

        $response = $this->httpClient->post($url, $payload, $this->headers);

        $this->storeInitiatedPayment([
            'pidx' => $response->pidx,
            ...$payload,
        ]);

        return redirect()->away($response->payment_url);
    }

    public function verify(array $payload): KhaltiVerifyResponse
    {
        $url = $this->baseUrl.'epayment/lookup/';

        $response = $this->httpClient->post($url, $payload, $this->headers);

        $this->finalizeTransaction((array) $response);

        return new KhaltiVerifyResponse((array) $response);
    }

    protected function storeInitiatedPayment(array $data): void
    {
        KhaltiLog::create([
            'status' => 'PENDING',
            'total_amount' => $data['amount'],
            'purchase_order_id' => $data['purchase_order_id'],
            'pidx' => $data['pidx'],
        ]);
    }

    protected function finalizeTransaction(array $data): void
    {
        $khaltiLog = KhaltiLog::where('pidx', $data['pidx'])->first();

        $khaltiLog->update([
            'status' => $data['status'],
            'transaction_id' => $data['transaction_id'],
            'fee' => $data['fee'],
            'refunded' => $data['refunded'],
            'response' => $data,
        ]);
    }
}
