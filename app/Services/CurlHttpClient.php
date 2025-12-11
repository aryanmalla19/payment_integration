<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\HttpClientInterface;

class CurlHttpClient implements HttpClientInterface
{
    private array $defaultHeaders = [
        'Content-Type:application/json',
        'Accept:application/json',
    ];

    private int $timeout = 10;

    public function get(string $url, array $headers = []): bool|object|string
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => $this->timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array_merge($this->defaultHeaders, $headers),
        ]);

        return $this->execute($ch);
    }

    public function post(string $url, array $data = [], array $headers = []): bool|object|string
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array_merge($this->defaultHeaders, $headers),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
        ]);

        return $this->execute($ch);
    }

    private function execute($ch): bool|object|string|null
    {
        $response = curl_exec($ch);

        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);

            return $error;
        }

        curl_close($ch);

        return json_decode($response);
    }
}
