<?php
// Database configuration file
// config/database.php

define('DB_HOST', 'localhost:3306');
define('DB_USER', 'renewed8_renewedhope');  // Change to your database username
define('DB_PASS', 'Umikel@123');      // Change to your database password
define('DB_NAME', 'renewed8_renewedhope');

// Create connection
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (Exception $e) {
        die("Database connection error: " . $e->getMessage());
    }
}

// Function to validate agent code (only specific codes)
function validateAgentCode($code) {
    $validCodes = ['ajingicoordinator01','ajingiteamleader01',
        'albasucoordinator01','albasuteamleader01',
        'bagwaicoordinator01','bagwaiteamleader01',
        'bebejicoordinator01','bebejiteamleader01',
        'bichicoordinator01','bichiteamleader01',
        'bunkurecoordinator01','bunkureteamleader01',
        'dalacoordinator01','dalateamleader01',
        'danbattacoordinator01','danbattateamleader01',
        'dawakinkuducoordinator01','dawakinkuduteamleader01',
        'dawakintofacoordinator01','dawakintofateamleader01',
        'doguwacoordinator01','doguwateamleader01',
        'faggecoordinator01','faggeteamleader01',
        'gabasawacoordinator01','gabasawateamleader01',
        'garkocoordinator01','garkoteamleader01',
        'garunmallamcoordinator01','garunmallamteamleader01',
        'gayacoordinator01','gayateamleader01',
        'gezawacoordinator01','gezawateamleader01',
        'gwalecoordinator01','gwaleteamleader01',
        'gwarzocoordinator01','gwarzoteamleader01',
        'kabocoordinator01','kaboteamleader01',
        'kanomunicipalcoordinator01','kanomunicipalteamleader01',
        'karayecoordinator01','karayeteamleader01',
        'kibiyacoordinator01','kibiyateamleader01',
        'kirucoordinator01','kiruteamleader01',
        'kumbotsocoordinator01','kumbotsoteamleader01',
        'kunchicoordinator01','kunchiteamleader01',
        'kuracoordinator01','kurateamleader01',
        'madobicoordinator01','madobiteamleader01',
        'makodacoordinator01','makodateamleader01',
        'minjibircoordinator01','minjibirteamleader01',
        'nasarawacoordinator01','nasarawateamleader01',
        'ranocoordinator01','ranoteamleader01',
        'rimingadocoordinator01','rimingadoteamleader01',
        'rogocoordinator01','rogoteamleader01',
        'shanonocoordinator01','shanonoteamleader01',
        'sumailacoordinator01','sumailateamleader01',
        'takaicoordinator01','takaiteamleader01',
        'taraunicoordinator01','tarauniteamleader01',
        'tofacoordinator01','tofateamleader01',
        'tsanyawacoordinator01','tsanyawateamleader01',
        'tudunwadacoordinator01','tudunwadateamleader01',
        'ungogocoordinator01','ungogoteamleader01',
        'warawacoordinator01','warawateamleader01',
        'wudilcoordinator01','wudilteamleader01'];
    return in_array(strtolower(trim($code)), $validCodes);
};

function getAgentCodeLimit($code) {
    $code = strtolower(trim($code));

    // First validate
    if (!validateAgentCode($code)) {
        return 0;
    }

    return (strpos($code, 'teamleader') !== false) ? 50 : 5;
}
if (!validateAgentCode($data['agent_code'])) {
    return ['success' => false, 'error' => 'Invalid agent code'];
}
// Function to check polling unit capacity
function checkPollingUnitCapacity($agentCode, $pollingUnit, $conn) {
    $limit = getAgentCodeLimit($agentCode);
    if ($limit == 0) return ['allowed' => false, 'message' => 'Invalid agent code'];
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM polling_unit_coordinators WHERE agent_code = ? AND polling_unit = ?");
    $stmt->bind_param("ss", $agentCode, $pollingUnit);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $currentCount = $row['count'];
    $stmt->close();
    
    if ($currentCount >= $limit) {
        return [
            'allowed' => false, 
            'message' => "This polling unit has reached its maximum capacity of {$limit} responses for agent code {$agentCode}."
        ];
    }
    
    $remaining = $limit - $currentCount;
    return [
        'allowed' => true,
        'remaining' => $remaining,
        'message' => "You can still submit {$remaining} more responses"
    ];
}

// Function to check for duplicate entries
function checkDuplicates($vin, $nin, $phone, $conn) {
    $errors = [];
    
    $stmt = $conn->prepare("SELECT id FROM polling_unit_coordinators WHERE vin = ?");
    $stmt->bind_param("s", $vin);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $errors[] = "VIN already registered";
    }
    $stmt->close();
    
    $stmt = $conn->prepare("SELECT id FROM polling_unit_coordinators WHERE nin = ?");
    $stmt->bind_param("s", $nin);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $errors[] = "NIN already registered";
    }
    $stmt->close();
    
    $stmt = $conn->prepare("SELECT id FROM polling_unit_coordinators WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $errors[] = "Phone number already registered";
    }
    $stmt->close();
    
    return $errors;
}

// Function to insert coordinator data
function insertCoordinator($data, $conn, $ip, $userAgent) {
    $stmt = $conn->prepare("INSERT INTO polling_unit_coordinators (
        agent_code, lga_name, ward, polling_unit, vin, 
        fullname, gender, phone, nin, bank_name, 
        account_number, ip_address, user_agent
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param(
        "sssssssssssss",
        $data['agent_code'],
        $data['lga_name'],
        $data['ward'],
        $data['polling_unit'],
        $data['vin'],
        $data['fullname'],
        $data['gender'],
        $data['phone'],
        $data['nin'],
        $data['bank_name'],
        $data['account_number'],
        $ip,
        $userAgent
    );
    
    if ($stmt->execute()) {
        $id = $stmt->insert_id;
        $stmt->close();
        return ['success' => true, 'id' => $id];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['success' => false, 'error' => $error];
    }
}
?>