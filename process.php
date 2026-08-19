<?php
session_start();
require_once 'config/database.php';

$ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Store form data for repopulation
$_SESSION['form_data'] = [
    'agentCode' => $_POST['agentCode'] ?? '',
    'localGovernment' => $_POST['localGovernment'] ?? '',
    'ward' => $_POST['ward'] ?? '',
    'pollingUnit' => $_POST['pollingUnit'] ?? '',
    'vin' => $_POST['vin'] ?? '',
    'fullname' => $_POST['fullname'] ?? '',
    'gender' => $_POST['gender'] ?? '',
    'phone' => $_POST['phone'] ?? '',
    'nin' => $_POST['nin'] ?? '',
    'bankName' => $_POST['bankName'] ?? '',
    'accountNumber' => $_POST['accountNumber'] ?? ''
];

// Sanitize inputs
$agent_code = strtolower(trim($_POST['agentCode'] ?? ''));
$lga_code = trim($_POST['lgaCode'] ?? '');
$lga_name = trim($_POST['localGovernment'] ?? '');
$ward = trim($_POST['ward'] ?? '');
$polling_unit = trim($_POST['pollingUnit'] ?? '');
$vin = trim($_POST['vin'] ?? '');
$fullname = trim($_POST['fullname'] ?? '');
$gender = $_POST['gender'] ?? '';
$phone = trim($_POST['phone'] ?? '');
$nin = trim($_POST['nin'] ?? '');
$account_name = trim($_POST['accountName'] ?? '');
$bank_name = trim($_POST['bankName'] ?? '');
$account_number = trim($_POST['accountNumber'] ?? '');




function validatePollingUnitFormat($pu) {
    return preg_match('/^[0-9\/]+$/', $pu);
}

function validatePhone($phone) {
    return preg_match('/^(0[789][01]\d{8}|[789][01]\d{8}|\+234[789][01]\d{8})$/', preg_replace('/\s+/', '', $phone));
}

function validateNIN($nin) {
    return preg_match('/^\d{11}$/', preg_replace('/\s+/', '', $nin));
}

function validateAccountNumber($acc) {
    return preg_match('/^\d{10}$/', preg_replace('/\s+/', '', $acc));
}

$errors = [];

// Agent Code validation
if (empty($agent_code)) {
    $errors[] = "Agent Code is required";
} 
// Polling Unit format validation
if (empty($polling_unit)) {
    $errors[] = "Polling Unit is required";
} elseif (!validatePollingUnitFormat($polling_unit)) {
    $errors[] = "Polling Unit can only contain numbers (0-9) and forward slashes (/)";
}

// Other validations
if (empty($lga_name)) $errors[] = "Local Government is required";
if (empty($ward) || $ward === "-- First select Local Government --" || $ward === "-- Select Ward --") $errors[] = "Ward is required";
if (empty($vin)) $errors[] = "VIN is required";
if (empty($fullname)) $errors[] = "Full name is required";
if (empty($gender)) $errors[] = "Gender is required";
if (empty($phone)) $errors[] = "Phone number is required";
if (empty($nin)) $errors[] = "NIN is required";
if (empty($bank_name)) $errors[] = "Bank is required";
if (empty($account_number)) $errors[] = "Account number is required";

// Format validations
if (!empty($phone) && !validatePhone($phone)) {
    $errors[] = "Invalid phone number format. Use Nigerian format (e.g., 08031234567)";
}
if (!empty($nin) && !validateNIN($nin)) {
    $errors[] = "NIN must be exactly 11 digits (numbers only)";
}
if (strlen($vin) < 6) {
    $errors[] = "VIN seems too short. Please provide a valid Voter Identification Number";
}
if (!empty($account_number) && !validateAccountNumber($account_number)) {
    $errors[] = "Account number must be exactly 10 digits";
}

if (!empty($errors)) {
    $_SESSION['message'] = "❌ Please fix the following errors:<br><br>• " . implode("<br>• ", $errors);
    $_SESSION['message_type'] = 'error-msg';
    header('Location: index.php');
    exit;
}

$conn = getDBConnection();
//

// Check polling unit capacity
$capacityCheck = checkPollingUnitCapacity($agent_code, $polling_unit, $conn);
if (!$capacityCheck['allowed']) {
    $_SESSION['message'] = "❌ " . $capacityCheck['message'];
    $_SESSION['message_type'] = 'error-msg';
    $conn->close();
    header('Location: index.php');
    exit;
}

// Check for duplicates
$duplicates = checkDuplicates($vin, $nin, $phone, $conn);
if (!empty($duplicates)) {
    $_SESSION['message'] = "❌ Duplicate entries found:<br><br>• " . implode("<br>• ", $duplicates);
    $_SESSION['message_type'] = 'error-msg';
    $conn->close();
    header('Location: index.php');
    exit;
}

$data = [
    'agent_code' => $agent_code, 
    'lga_name' => $lga_name,
    'ward' => $ward, 
    'polling_unit' => $polling_unit, 
    'vin' => $vin,
    'fullname' => $fullname, 
    'gender' => $gender, 
    'phone' => $phone,
    'nin' => $nin, 
    'bank_name' => $bank_name,
    'account_number' => $account_number
];

$result = insertCoordinator($data, $conn, $ip_address, $user_agent);
$conn->close();

if ($result['success']) {
    // Clear session data on success
    session_destroy();
    session_start();
    $_SESSION['message'] = "✅ <strong>Registration Successful!</strong><br><br>Thank you, " . htmlspecialchars($fullname) . ".<br><br>📋 <strong>Registration Details:</strong><br>• Agent Code: <strong>{$agent_code}</strong><br>• Polling Unit: <strong>{$polling_unit}</strong><br>• Remaining slots for this polling unit: <strong>{$capacityCheck['remaining']}</strong>";
    $_SESSION['message_type'] = 'success-msg';
    header('Location: success.php');
} else {
    $_SESSION['message'] = "❌ Database error: " . $result['error'];
    $_SESSION['message_type'] = 'error-msg';
    header('Location: index.php');
}
exit;
?>