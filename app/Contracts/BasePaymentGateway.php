<?php

declare(strict_types=1);

namespace App\Contracts;

abstract class BasePaymentGateway implements PaymentGatewayInterface
{
    public function __construct(public HttpClientInterface $httpClient) {}

    abstract protected function storeInitiatedPayment(array $data): void;

    abstract protected function finalizeTransaction(array $data): void;
}
