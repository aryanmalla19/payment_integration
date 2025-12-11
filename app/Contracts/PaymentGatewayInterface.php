<?php

declare(strict_types=1);

namespace App\Contracts;

interface PaymentGatewayInterface
{
    public function payment(array $payload);

    public function verify(array $payload): BasePaymentVerifyResponse;
}
