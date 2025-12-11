<?php

if (! function_exists('esewa_signature_hash')) {
    function esewa_signature_hash(array $signatureData, string $key): string
    {
        $signatureString = '';

        foreach ($signatureData as $signatureField => $signatureValue) {
            $signatureString .= $signatureField.'='.$signatureValue.',';
        }

        $signatureString = substr($signatureString, 0, -1);

        $s = hash_hmac('sha256', $signatureString, $key, true);

        return base64_encode($s);
    }
}
