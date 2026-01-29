<?php
// ================= CLEAN OUTPUT =================
ob_start();
header('Content-Type: application/json');
session_start();
require "../conn.php";

// ================= AUTH =================
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// ================= INPUTS =================
$network = trim($_POST['network'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$amount  = (int) ($_POST['amount'] ?? 0); // MUST BE INTEGER

if ($network === '' || $phone === '' || $amount <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
    exit;
}

// ================= NETWORK MAP =================
$network_ids = [
    'MTN'     => '01',
    'GLO'     => '02',
    '9MOBILE' => '03',
    'AIRTEL'  => '04'
];

if (!isset($network_ids[$network])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid network']);
    exit;
}

$network_code = $network_ids[$network];
$ref = 'AT' . mt_rand(100000, 999999);

// ================= SANITIZE =================
$phone = mysqli_real_escape_string($conn, $phone);
$ref   = mysqli_real_escape_string($conn, $ref);

// ================= CHECK BALANCE =================
$balQ = mysqli_query($conn, "SELECT balance FROM users WHERE id = $user_id LIMIT 1");
if (!$balQ || mysqli_num_rows($balQ) === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Wallet not found']);
    exit;
}

$balance = (float) mysqli_fetch_assoc($balQ)['balance'];

if ($balance < $amount) {
    echo json_encode(['status' => 'error', 'message' => 'Insufficient wallet balance']);
    exit;
}

// ================= START TRANSACTION =================
mysqli_begin_transaction($conn);

try {

    // ===== DEDUCT BALANCE =====
    if (!mysqli_query(
        $conn,
        "UPDATE users SET balance = balance - $amount WHERE id = $user_id"
    )) {
        throw new Exception('Balance deduction failed');
    }

    // ================= CALL NELLOBYTE =================
    $userid = "CK101268685";
    $apikey = "28065R9M3P20750S7XQ2N103LBIBGY73B67B75YIDRC310R4TCPHGE3503EM7DEL";

    $url = "https://www.nellobytesystems.com/APIAirtimeV1.asp?"
        . "UserID=" . urlencode($userid)
        . "&APIKey=" . urlencode($apikey)
        . "&MobileNetwork=" . urlencode($network_code)
        . "&Amount=" . urlencode($amount)
        . "&MobileNumber=" . urlencode($phone);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        throw new Exception('Unable to reach airtime server');
    }

    curl_close($ch);

    // ================= RESPONSE CHECK =================
    $responseClean = strtoupper(trim($response));

    // LOG RESPONSE (SAFE)
    file_put_contents(
        __DIR__ . "/nellobyte_log.txt",
        date("Y-m-d H:i:s") . " | " . $responseClean . PHP_EOL,
        FILE_APPEND
    );

    $successWords = ['100', 'SUCCESS', 'TRANSACTION SUCCESSFUL'];

    $status = 'failed';
    foreach ($successWords as $word) {
        if (strpos($responseClean, $word) !== false) {
            $status = 'success';
            break;
        }
    }

    // ================= SAVE TRANSACTION =================
    if (!mysqli_query(
        $conn,
        "INSERT INTO transactions 
        (user_id, amount, type, status, ref, phone, datasize, code)
        VALUES 
        ($user_id, $amount, 'airtime purchase', '$status', '$ref', '$phone', 0, '')"
    )) {
        throw new Exception('Transaction record failed');
    }

    // ================= FAILED → REFUND =================
    if ($status === 'failed') {

        mysqli_query(
            $conn,
            "UPDATE users SET balance = balance + $amount WHERE id = $user_id"
        );

        mysqli_commit($conn);

        echo json_encode([
            'status' => 'error',
            'message' => 'Recharge failed: ' . substr($responseClean, 0, 120)
        ]);
        exit;
    }

    // ================= SUCCESS =================
    mysqli_commit($conn);

    echo json_encode([
        'status' => 'success',
        'message' => 'Airtime purchased successfully',
        'ref' => $ref
    ]);

} catch (Exception $e) {

    mysqli_rollback($conn);

    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

exit;


