<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Contracts\BasePaymentVerifyResponse;

class EsewaVerifyResponse extends BasePaymentVerifyResponse
{
    public function isSuccess(): bool
    {
        return $this->status === 'complete';
    }
}
