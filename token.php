<?php
header('Content-Type: application/json');
include "koneksi.php";

// CEK POST
if (!isset($_POST['id']) || !isset($_POST['total'])) {
    echo json_encode(["error" => "Data tidak lengkap"]);
    exit;
}

$serverKey = "Mid-server-gPIFq1XqD89pDDHL291ayRmt";

$id     = $_POST['id'];
$total  = (int) $_POST['total'];

// DATA TRANSAKSI
$data = [
    "transaction_details" => [
        "order_id"      => $id,
        "gross_amount"  => $total
    ],
    "customer_details" => [
        "first_name" => "Customer"
    ]
];

// CURL REQUEST KE MIDTRANS
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://app.sandbox.midtrans.com/snap/v1/transactions");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Basic " . base64_encode($serverKey . ":")
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

// KIRIM KE FRONTEND
echo json_encode([
    "token" => $result["token"] ?? null,
    "order_id" => $id,
    "raw" => $result
]);
?>

