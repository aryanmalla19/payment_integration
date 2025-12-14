<?php

use App\Services\ConnectIpsPaymentGateway;
use App\Services\EsewaPaymentGateway;
use App\Services\KhaltiPaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Welcome';
});

Route::get('payment/esewa', function (EsewaPaymentGateway $paymentGateway) {
    return $paymentGateway->payment([
        'success_url' => 'http://localhost:8000/payment/esewa/success',
        'failure_url' => 'http://localhost:8000/payment/esewa/failure',
        'amount' => 100,
        'total_amount' => 100,
        'product_delivery_charge' => 0,
        'product_service_charge' => 0,
        'tax_amount' => 0,
    ]);
});

Route::get('payment/esewa/success', function (Request $request, EsewaPaymentGateway $paymentGateway) {
    $data = json_decode(base64_decode($request->get('data')));

    return $paymentGateway->verify([
        'total_amount' => 100,
        'transaction_uuid' => $data->transaction_uuid,
    ]);
});

Route::get('payment/esewa/failure', function () {
    return 'Payment Failure';
});

Route::get('payment/khalti', function (KhaltiPaymentGateway $paymentGateway) {
    return $paymentGateway->payment([
        'return_url' => 'http://localhost:8000/payment/khalti/success',
        'website_url' => 'http://localhost:8000',
        'amount' => 1000,
        'purchase_order_id' => uniqid(),
        'purchase_order_name' => 'Aryan Malla (Test)',
    ]);
});

Route::get('payment/khalti/success', function (Request $request, KhaltiPaymentGateway $paymentGateway) {
    $data = $request->all();

    return $paymentGateway->verify(['pidx' => $data['pidx']]);
});

Route::get('payment/khalti/failure', function () {
    return 'Payment Failure';
});


Route::get('payment/connectips', function(ConnectIpsPaymentGateway $paymentGateway){
    return $paymentGateway->payment([
        'TXNID' => uniqid(),
        'TXNDATE' => now()->format('d-m-Y'),
        'TXNCRNCY' => 'NPR',
        'TXNAMT' => 1000, // in paisa
        'REFERENCEID' => 'TEST',
        'REMARKS' => 'TEST',
        'PARTICULARS' => 'TEST',
    ]);
});

Route::get('payment/connectips/success', function(ConnectIpsPaymentGateway $paymentGateway){
    return $paymentGateway->verify([
        'referenceId' => 'TEST',
        'txnAmt' => 1000,
    ]);
});

Route::get('payment/connectips/details', function(ConnectIpsPaymentGateway $paymentGateway){
    return $paymentGateway->detail();
});
