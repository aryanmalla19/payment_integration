<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\BasePaymentGateway;
use App\Contracts\HttpClientInterface;
use App\DTOs\EsewaVerifyResponse;
use App\Models\EsewaLog;

class EsewaPaymentGateway extends BasePaymentGateway
{
    private string $baseUrl;

    private string $apiKey;

    private string $productCode;

    public function __construct(HttpClientInterface $httpClient)
    {
        parent::__construct($httpClient);

        $this->baseUrl = config('services.payment.esewa.url');
        $this->apiKey = config('services.payment.esewa.key');
        $this->productCode = config('services.payment.esewa.code');
    }

    public function payment(array $payload)
    {
        $url = $this->baseUrl.'main/v2/form';

        $transactionCode = uniqid();

        $individualPaymentData = [
            'total_amount' => $payload['total_amount'],
            'transaction_uuid' => $transactionCode,
            'product_code' => $this->productCode,
        ];

        $signature = esewa_signature_hash($individualPaymentData, $this->apiKey);

        $this->storeInitiatedPayment($individualPaymentData);

        $payload = [
            'product_code' => $this->productCode,
            'transaction_uuid' => $transactionCode,
            'signed_field_names' => 'total_amount,transaction_uuid,product_code',
            'signature' => $signature,
            ...$payload,
        ];

        return view('components.payment', ['payload' => $payload, 'url' => $url]);
    }

    public function verify(array $payload): EsewaVerifyResponse
    {
        $url = $this->baseUrl."transaction/status?product_code={$this->productCode}&total_amount={$payload['total_amount']}&transaction_uuid={$payload['transaction_uuid']}";
        $response = $this->httpClient->get($url);

        $this->finalizeTransaction((array) $response);

        return new EsewaVerifyResponse((array) $response);
    }

    protected function storeInitiatedPayment(array $data): void
    {
        EsewaLog::create([
            'status' => 'PENDING',
            ...$data,
        ]);
    }

    protected function finalizeTransaction(array $data): void
    {
        $esewaLog = EsewaLog::where('transaction_uuid', $data['transaction_uuid'])->first();

        $esewaLog->update([
            'status' => $data['status'],
            'ref_id' => $data['ref_id'],
            'response' => $data,
        ]);
    }
}
