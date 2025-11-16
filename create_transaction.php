<?php
// -------------------------------
// CONFIG
// -------------------------------
$serverKey = "SB-Mid-server-UpdDkpvU9LwcjKRYhcWwKeXL"; // ganti dengan server key sandbox
$api = "https://app.sandbox.midtrans.com/snap/v1/transactions";

// -------------------------------
// DATA TRANSAKSI
// -------------------------------
$data = [
    "transaction_details" => [
        "order_id" => "ORDER-" . time(),
        "gross_amount" => 15000
    ],
    "customer_details" => [
        "first_name" => "User",
        "email" => "user@mail.com"
    ]
];

// -------------------------------
// CURL REQUEST
// -------------------------------
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Accept: application/json",
    "Authorization: Basic ".base64_encode($serverKey.":")
]);

$result = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

// -------------------------------
// OUTPUT
// -------------------------------
header('Content-Type: application/json');
echo $result;
