<?php
// process_purchase.php
header('Content-Type: text/html; charset=utf-8');
session_start();
require "../conn.php"; // your DB connection

// API credentials
$userid = "09029849680";
$pass   = "4ed4f92ae7d9ea494fe06c";

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    exit('<span style="color:red">Bad request.</span>');
}

// Logged-in user
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) exit('<span style="color:red">User not logged in.</span>');

// Get POST fields
$phone = trim($_POST['phone'] ?? '');
$network = $_POST['network'] ?? '';
$datatype = $_POST['datatype'] ?? '';
$planid = $_POST['planid'] ?? '';
$bypass = $_POST['bypass'] ?? 'no';

if (!$phone || !$network || !$datatype || !$planid) {
    exit('<span style="color:red">Please fill all required fields.</span>');
}

// Fetch user balance
$userQuery = mysqli_query($conn, "SELECT balance FROM users WHERE id='$user_id'");
if (!$userQuery || mysqli_num_rows($userQuery) == 0) {
    exit('<span style="color:red">User not found.</span>');
}
$userData = mysqli_fetch_assoc($userQuery);
$wallet = floatval($userData['balance']);

// Generate transaction reference
$user_ref = 'ref' . time() . substr(str_shuffle("ABCDEFGH1234567890"), 0, 6);

// Map network + datatype to API endpoint
$network = strtolower($network);
$apiUrl = '';

switch ($network) {
    case 'mtn':
        $apiUrl = $datatype === 'direct'
            ? "https://mobileairtimeng.com/httpapi/databundles?userid=" . urlencode($userid) .
              "&pass=" . urlencode($pass) . "&network=1&phone=" . urlencode($phone) .
              "&planid=" . urlencode($planid) . "&jsn=json&user_ref=" . urlencode($user_ref)
            : "https://mobileairtimeng.com/httpapi/datashare?userid=" . urlencode($userid) .
              "&pass=" . urlencode($pass) . "&network=1&phone=" . urlencode($phone) .
              "&datasize=" . urlencode($planid) . "&jsn=json&user_ref=" . urlencode($user_ref);
        break;

    case 'airtel':
        $apiUrl = $datatype === 'direct'
            ? "https://mobileairtimeng.com/httpapi/databundles?userid=" . urlencode($userid) .
              "&pass=" . urlencode($pass) . "&network=2&phone=" . urlencode($phone) .
              "&planid=" . urlencode($planid) . "&jsn=json&user_ref=" . urlencode($user_ref)
            : "https://mobileairtimeng.com/httpapi/airtel_data_share?userid=" . urlencode($userid) .
              "&pass=" . urlencode($pass) . "&phone=" . urlencode($phone) .
              "&plantype=sme&planid=" . urlencode($planid) . "&jsn=json&user_ref=" . urlencode($user_ref);
        break;

    case 'glo':
        $apiUrl = "https://mobileairtimeng.com/httpapi/glo_data_share?userid=" . urlencode($userid) .
                  "&pass=" . urlencode($pass) . "&phone=" . urlencode($phone) .
                  "&datasize=" . urlencode($planid) . "&jsn=json&user_ref=" . urlencode($user_ref);
        break;

    case '9mobile':
        $apiUrl = "https://mobileairtimeng.com/httpapi/nine_data_share?userid=" . urlencode($userid) .
                  "&pass=" . urlencode($pass) . "&phone=" . urlencode($phone) .
                  "&datasize=" . urlencode($planid) . "&jsn=json&user_ref=" . urlencode($user_ref);
        break;

    default:
        exit('<span style="color:red">Invalid network selected.</span>');
}

// Call API
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$curlErr = curl_error($ch);
curl_close($ch);

if (!$response) {
    exit('<span style="color:red">Request failed: ' . htmlspecialchars($curlErr) . '</span>');
}

// Parse API response
$resp = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    exit('<span style="color:red">Invalid API response: ' . htmlspecialchars($response) . '</span>');
}

$code = $resp['code'] ?? 0;
$message = $resp['message'] ?? $resp['msg'] ?? 'Unknown response';

// Amount returned by API
$amount = floatval($resp['amount_charged'] ?? $resp['amount'] ?? 0);
if ($amount <= 0 && $code == 100) {
    exit('<span style="color:red">Invalid amount returned by API.</span>');
}

// Escape for SQL
$phoneEsc = mysqli_real_escape_string($conn, $phone);
$planEsc  = mysqli_real_escape_string($conn, $planid);
$statusText = ($code == 100) ? 'completed' : 'failed';
$codeInt = intval($code);

// Check wallet for success
if ($statusText === 'completed' && $wallet < $amount) {
    // Insert failed transaction
    mysqli_query($conn, "INSERT INTO transactions (user_id, amount, type, status, ref, phone, datasize, code)
        VALUES ('$user_id', '$amount', 'data', 'failed', '$user_ref', '$phoneEsc', '$planEsc', '$codeInt')");

    exit('<span style="color:red">Insufficient wallet balance.</span>');
}

// Deduct wallet if success
if ($statusText === 'completed') {
    mysqli_query($conn, "UPDATE users SET balance = balance - $amount WHERE id='$user_id'");
}

// Insert transaction (success or failed)
mysqli_query($conn, "INSERT INTO transactions (user_id, amount, type, status, ref, phone, datasize, code)
    VALUES ('$user_id', '$amount', 'data', '$statusText', '$user_ref', '$phoneEsc', '$planEsc', '$codeInt')");

// Output message
if ($statusText === 'completed') {
    echo '<div style="color:green">✅ Purchase successful. Ref: ' . htmlspecialchars($user_ref) .
         '<br>Amount charged: ₦' . number_format($amount) . '</div>';
} else {
    echo '<div style="color:red">❌ Purchase failed: ' . htmlspecialchars($message) . '</div>';
}
?>
