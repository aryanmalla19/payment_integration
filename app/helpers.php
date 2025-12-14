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


if(! function_exists('connectips_signature_hash')) {
    function connectips_signature_hash(array $signatureData, string $path): string
    {
        $message = "MERCHANTID={$signatureData['MERCHANTID']},APPID={$signatureData['APPID']},APPNAME={$signatureData['APPNAME']},TXNID={$signatureData['TXNID']},TXNDATE={$signatureData['TXNDATE']},TXNCRNCY={$signatureData['TXNCRNCY']},TXNAMT={$signatureData['TXNAMT']},REFERENCEID={$signatureData['REFERENCEID']},REMARKS={$signatureData['REMARKS']},PARTICULARS={$signatureData['PARTICULARS']},TOKEN=TOKEN";

        $privateKey = openssl_pkey_get_private(
            file_get_contents(storage_path($path))
        );

        openssl_sign($message, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        return base64_encode($signature);
    }

}

if(! function_exists('connectips_signature_hash_validation')) {
    function connectips_signature_hash_validation(array $signatureData, string $path): string
    {
        $message = "MERCHANTID={$signatureData['merchantId']},APPID={$signatureData['appId']},REFERENCEID={$signatureData['referenceId']},TXNAMT={$signatureData['txnAmt']}";

        $privateKey = openssl_pkey_get_private(
            file_get_contents(storage_path($path))
        );

        openssl_sign($message, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        return base64_encode($signature);
    }

}
