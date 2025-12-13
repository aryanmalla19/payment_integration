<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\BasePaymentGateway;
use App\Contracts\BasePaymentVerifyResponse;
use App\Contracts\HttpClientInterface;

class ConnectIpsPaymentGateway extends BasePaymentGateway
{
    private string $baseUrl;
    private string $merchantId;
    private string $appId;
    private string $appName;
    private string $privateKeyPath;

    public function __construct(HttpClientInterface $httpClient)
    {
        parent::__construct($httpClient);
        $this->baseUrl = config('services.payment.connectips.url');
        $this->merchantId = config('services.payment.connectips.merchantId');
        $this->appId = config('services.payment.connectips.appId');
        $this->appName = config('services.payment.connectips.appName');
        $this->privateKeyPath = config('services.payment.connectips.privateKeyPath');
    }

    public function payment(array $payload)
    {
        $url = $this->baseUrl . 'connectipswebgw/loginpage';

        $mergedPayload = [
            'MERCHANTID' => $this->merchantId,
            'APPID' => $this->appId,
            'APPNAME' => $this->appName,
            ...$payload,
        ];

        $token = connectips_signature_hash($mergedPayload, $this->privateKeyPath);

        $actualPayload = [
            'TOKEN' => $token,
            ...$mergedPayload,
        ];

        return view('components.payment', ['payload' => $actualPayload, 'url' => $url]);
    }

    public function verify(array $payload): BasePaymentVerifyResponse
    {
        // TODO: Implement verify() method.
    }

    protected function storeInitiatedPayment(array $data): void
    {
        // TODO: Implement storeInitiatedPayment() method.
    }

    protected function finalizeTransaction(array $data): void
    {
        // TODO: Implement finalizeTransaction() method.
    }
}
