<?php
session_start();
require_once '../config/database.php';

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();

// Get statistics
$stats = [];

// Total registrations
$result = $conn->query("SELECT COUNT(*) as total FROM polling_unit_coordinators");
$stats['total'] = $result->fetch_assoc()['total'];

// Registrations by agent code
$agentCodes = ['ungogo001', 'ungogo002', 'ungogo003', 'ungogo004'];
$agentStats = [];
foreach ($agentCodes as $code) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM polling_unit_coordinators WHERE agent_code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();
    $agentStats[$code] = $result->fetch_assoc()['count'];
    $stmt->close();
}

// Male/Female count
$result = $conn->query("SELECT gender, COUNT(*) as count FROM polling_unit_coordinators GROUP BY gender");
$genderStats = [];
while ($row = $result->fetch_assoc()) {
    $genderStats[$row['gender']] = $row['count'];
}

// Registrations by LGA
$result = $conn->query("SELECT lga_name, COUNT(*) as count FROM polling_unit_coordinators GROUP BY lga_name ORDER BY count DESC LIMIT 10");
$lgaStats = [];
while ($row = $result->fetch_assoc()) {
    $lgaStats[] = $row;
}

// Recent registrations
$result = $conn->query("SELECT * FROM polling_unit_coordinators ORDER BY submitted_at DESC LIMIT 10");
$recentRegistrations = [];
while ($row = $result->fetch_assoc()) {
    $recentRegistrations[] = $row;
}

// Get filter parameters
$search = $_GET['search'] ?? '';
$lga_filter = $_GET['lga'] ?? '';
$gender_filter = $_GET['gender'] ?? '';
$agent_filter = $_GET['agent_code'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Build query for users list
$query = "SELECT * FROM polling_unit_coordinators WHERE 1=1";
$countQuery = "SELECT COUNT(*) as total FROM polling_unit_coordinators WHERE 1=1";
$params = [];
$types = "";

if ($search) {
    $query .= " AND (fullname LIKE ? OR vin LIKE ? OR phone LIKE ? OR nin LIKE ?)";
    $countQuery .= " AND (fullname LIKE ? OR vin LIKE ? OR phone LIKE ? OR nin LIKE ?)";
    $searchParam = "%$search%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
    $types .= "ssss";
}

if ($lga_filter) {
    $query .= " AND lga_name = ?";
    $countQuery .= " AND lga_name = ?";
    $params[] = $lga_filter;
    $types .= "s";
}

if ($gender_filter) {
    $query .= " AND gender = ?";
    $countQuery .= " AND gender = ?";
    $params[] = $gender_filter;
    $types .= "s";
}

if ($agent_filter) {
    $query .= " AND agent_code = ?";
    $countQuery .= " AND agent_code = ?";
    $params[] = strtolower($agent_filter);
    $types .= "s";
}

if ($date_from) {
    $query .= " AND DATE(submitted_at) >= ?";
    $countQuery .= " AND DATE(submitted_at) >= ?";
    $params[] = $date_from;
    $types .= "s";
}

if ($date_to) {
    $query .= " AND DATE(submitted_at) <= ?";
    $countQuery .= " AND DATE(submitted_at) <= ?";
    $params[] = $date_to;
    $types .= "s";
}

$query .= " ORDER BY submitted_at DESC LIMIT $limit OFFSET $offset";

// Execute count query
$stmt = $conn->prepare($countQuery);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalRecords = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $limit);

// Execute main query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$users = $stmt->get_result();

// Get unique LGAs for filter
$lgaResult = $conn->query("SELECT DISTINCT lga_name FROM polling_unit_coordinators ORDER BY lga_name");
$lgas = [];
while ($row = $lgaResult->fetch_assoc()) {
    $lgas[] = $row['lga_name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Admin Dashboard | RHA Kano State</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f7f5;
            font-family: 'Inter', sans-serif;
        }

        /* Print Styles - Only hide non-printable elements */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            
            /* Hide everything that's not the table section */
            .sidebar,
            .top-bar,
            .stats-grid,
            .agent-stats-grid,
            .charts-section,
            .filters-section,
            .menu-toggle,
            .table-header .export-buttons,
            .pagination,
            .logout-btn,
            .user-info span:first-child,
            .view-btn,
            .table-header h3 {
                display: none !important;
            }
            
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            
            .table-section {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
            
            table {
                width: 100%;
                border-collapse: collapse;
            }
            
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            
            th {
                background: #f2f2f2;
                font-weight: bold;
            }
            
            /* Add print title */
            .print-title {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
            }
            
            .print-title h2 {
                color: #1a3a1a;
                margin-bottom: 5px;
            }
            
            .print-title p {
                color: #666;
                font-size: 12px;
            }
            
            .badge {
                border: none;
                padding: 2px 6px;
            }
            
            .view-btn {
                display: none;
            }
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(180deg, #1a3a1a 0%, #0d260d 100%);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h3 {
            font-size: 18px;
            margin-top: 10px;
        }

        .sidebar-header p {
            font-size: 12px;
            opacity: 0.7;
            margin-top: 5px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .menu-item i {
            width: 20px;
            font-size: 18px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 20px;
            transition: all 0.3s;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            border-radius: 16px;
            padding: 15px 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-title h2 {
            font-size: 24px;
            color: #1a3a1a;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background: #c7362b;
            color: white;
            padding: 8px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #a0281f;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-info h3 {
            font-size: 28px;
            color: #1a3a1a;
            font-weight: 700;
        }

        .stat-info p {
            color: #666;
            font-size: 13px;
            margin-top: 5px;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i {
            font-size: 24px;
            color: #2e7d32;
        }

        /* Agent Code Cards */
        .agent-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .agent-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8faf8 100%);
            border-radius: 20px;
            padding: 20px;
            border-left: 4px solid;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            cursor: pointer;
        }

        .agent-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .agent-card.ungogo001 { border-left-color: #1976d2; }
        .agent-card.ungogo002 { border-left-color: #2e7d32; }
        .agent-card.ungogo003 { border-left-color: #f57c00; }
        .agent-card.ungogo004 { border-left-color: #9c27b0; }

        .agent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .agent-code {
            font-weight: 700;
            font-size: 18px;
            font-family: monospace;
        }

        .agent-card.ungogo001 .agent-code { color: #1976d2; }
        .agent-card.ungogo002 .agent-code { color: #2e7d32; }
        .agent-card.ungogo003 .agent-code { color: #f57c00; }
        .agent-card.ungogo004 .agent-code { color: #9c27b0; }

        .agent-count {
            font-size: 36px;
            font-weight: 700;
            color: #1a3a1a;
            margin-bottom: 8px;
        }

        .agent-limit {
            font-size: 12px;
            color: #666;
        }

        .agent-filter-btn {
            background: none;
            border: none;
            color: #2e7d32;
            cursor: pointer;
            font-size: 12px;
            margin-top: 10px;
            text-decoration: underline;
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .chart-card h3 {
            margin-bottom: 20px;
            color: #1a3a1a;
            font-size: 18px;
        }

        canvas {
            max-height: 300px;
        }

        /* Filters Section */
        .filters-section {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .filter-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #666;
        }

        .filter-group input, .filter-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .btn-filter, .btn-reset {
            padding: 10px 20px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-filter {
            background: #2e7d32;
            color: white;
        }

        .btn-reset {
            background: #e0e0e0;
            color: #333;
        }

        /* Table Section */
        .table-section {
            background: white;
            border-radius: 20px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .export-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-export {
            padding: 8px 16px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            background: #1a3a1a;
            color: white;
        }

        .print-title {
            display: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f5f7f5;
            font-weight: 600;
            color: #1a3a1a;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-male {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-female {
            background: #fce4ec;
            color: #c2185b;
        }

        .badge-agent {
            background: #e8f5e8;
            color: #2e7d32;
            font-family: monospace;
        }

        .view-btn {
            background: #2e7d32;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination a {
            padding: 8px 14px;
            background: #f5f7f5;
            color: #1a3a1a;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .pagination a.active {
            background: #2e7d32;
            color: white;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #1e4a1e, #2e7d32);
            color: white;
            padding: 20px;
            border-radius: 24px 24px 0 0;
            position: sticky;
            top: 0;
        }

        .modal-body {
            padding: 20px;
        }

        .detail-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-label {
            font-weight: 600;
            width: 40%;
            color: #666;
        }

        .detail-value {
            width: 60%;
            color: #333;
        }

        .close-modal {
            float: right;
            cursor: pointer;
            font-size: 24px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                left: -260px;
            }
            .sidebar.active {
                left: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .menu-toggle {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: #1a3a1a;
                color: white;
                padding: 10px;
                border-radius: 8px;
                cursor: pointer;
            }
            .top-bar {
                margin-top: 50px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .agent-stats-grid {
                grid-template-columns: 1fr;
            }
            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (min-width: 769px) {
            .menu-toggle {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-user-check" style="font-size: 40px;"></i>
            <h3>RHA Admin Panel</h3>
            <p>Polling Unit Coordinators</p>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="menu-item" onclick="showUsers()">
                <i class="fas fa-users"></i>
                <span>All Registrations</span>
            </a>
            <a href="#" class="menu-item" onclick="window.location.reload()">
                <i class="fas fa-chart-line"></i>
                <span>Statistics</span>
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h2>Dashboard Overview</h2>
            </div>
            <div class="user-info">
                <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- Total Registrations Card -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo number_format($stats['total']); ?></h3>
                    <p>Total Registrations</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Agent Code Summary Cards -->
        <div class="agent-stats-grid">
            <div class="agent-card ungogo001" onclick="filterByAgent('ungogo001')">
                <div class="agent-header">
                    <span class="agent-code">ungogo001</span>
                    <i class="fas fa-user-check" style="color: #1976d2; font-size: 24px;"></i>
                </div>
                <div class="agent-count"><?php echo number_format($agentStats['ungogo001']); ?></div>
                <div class="agent-limit">Limit: 5 responses per polling unit</div>
                <button class="agent-filter-btn" onclick="event.stopPropagation(); filterByAgent('ungogo001')">
                    <i class="fas fa-filter"></i> View all
                </button>
            </div>
            <div class="agent-card ungogo002" onclick="filterByAgent('ungogo002')">
                <div class="agent-header">
                    <span class="agent-code">ungogo002</span>
                    <i class="fas fa-user-check" style="color: #2e7d32; font-size: 24px;"></i>
                </div>
                <div class="agent-count"><?php echo number_format($agentStats['ungogo002']); ?></div>
                <div class="agent-limit">Limit: 5 responses per polling unit</div>
                <button class="agent-filter-btn" onclick="event.stopPropagation(); filterByAgent('ungogo002')">
                    <i class="fas fa-filter"></i> View all
                </button>
            </div>
            <div class="agent-card ungogo003" onclick="filterByAgent('ungogo003')">
                <div class="agent-header">
                    <span class="agent-code">ungogo003</span>
                    <i class="fas fa-user-check" style="color: #f57c00; font-size: 24px;"></i>
                </div>
                <div class="agent-count"><?php echo number_format($agentStats['ungogo003']); ?></div>
                <div class="agent-limit">Limit: 10 responses per polling unit</div>
                <button class="agent-filter-btn" onclick="event.stopPropagation(); filterByAgent('ungogo003')">
                    <i class="fas fa-filter"></i> View all
                </button>
            </div>
            <div class="agent-card ungogo004" onclick="filterByAgent('ungogo004')">
                <div class="agent-header">
                    <span class="agent-code">ungogo004</span>
                    <i class="fas fa-user-check" style="color: #9c27b0; font-size: 24px;"></i>
                </div>
                <div class="agent-count"><?php echo number_format($agentStats['ungogo004']); ?></div>
                <div class="agent-limit">Limit: 10 responses per polling unit</div>
                <button class="agent-filter-btn" onclick="event.stopPropagation(); filterByAgent('ungogo004')">
                    <i class="fas fa-filter"></i> View all
                </button>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-card">
                <h3><i class="fas fa-venus-mars"></i> Gender Distribution</h3>
                <canvas id="genderChart"></canvas>
            </div>
            <div class="chart-card">
                <h3><i class="fas fa-chart-bar"></i> Top 10 LGAs by Registration</h3>
                <canvas id="lgaChart"></canvas>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section" id="filtersSection">
            <h3 style="margin-bottom: 15px;"><i class="fas fa-filter"></i> Filter Registrations</h3>
            <form method="GET" action="" id="filterForm">
                <div class="filters-grid">
                    <div class="filter-group">
                        <label>Search (Name/VIN/Phone/NIN)</label>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search...">
                    </div>
                    <div class="filter-group">
                        <label>Agent Code</label>
                        <select name="agent_code" id="agentCodeFilter">
                            <option value="">All Agent Codes</option>
                            <option value="ungogo001" <?php echo $agent_filter == 'ungogo001' ? 'selected' : ''; ?>>ungogo001 (Limit: 5)</option>
                            <option value="ungogo002" <?php echo $agent_filter == 'ungogo002' ? 'selected' : ''; ?>>ungogo002 (Limit: 5)</option>
                            <option value="ungogo003" <?php echo $agent_filter == 'ungogo003' ? 'selected' : ''; ?>>ungogo003 (Limit: 10)</option>
                            <option value="ungogo004" <?php echo $agent_filter == 'ungogo004' ? 'selected' : ''; ?>>ungogo004 (Limit: 10)</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Local Government</label>
                        <select name="lga">
                            <option value="">All LGAs</option>
                            <?php foreach ($lgas as $lga): ?>
                                <option value="<?php echo htmlspecialchars($lga); ?>" <?php echo $lga_filter == $lga ? 'selected' : ''; ?>><?php echo htmlspecialchars($lga); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="">All</option>
                            <option value="Male" <?php echo $gender_filter == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo $gender_filter == 'Female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Date From</label>
                        <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                    </div>
                    <div class="filter-group">
                        <label>Date To</label>
                        <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Apply Filters</button>
                        <a href="dashboard.php" class="btn-reset"><i class="fas fa-redo"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <div class="table-header">
                <h3><i class="fas fa-list"></i> Registered Coordinators</h3>
                <div class="export-buttons">
                    <button class="btn-export" onclick="exportToCSV()"><i class="fas fa-file-csv"></i> Export CSV</button>
                    <button class="btn-export" onclick="printTable()"><i class="fas fa-print"></i> Print Table</button>
                </div>
            </div>
            
            <!-- Print Title (hidden normally, visible in print) -->
            <div class="print-title">
                <h2>RENEWED HOPE AMBASSADORS (RHA) - KANO STATE</h2>
                <h3>Polling Unit Coordinators Registration Report</h3>
                <p>Generated on: <?php echo date('F j, Y g:i A'); ?></p>
                <?php if ($search || $lga_filter || $gender_filter || $agent_filter || $date_from || $date_to): ?>
                    <p><strong>Filters Applied:</strong> 
                    <?php 
                        $filters = [];
                        if ($search) $filters[] = "Search: $search";
                        if ($agent_filter) $filters[] = "Agent Code: $agent_filter";
                        if ($lga_filter) $filters[] = "LGA: $lga_filter";
                        if ($gender_filter) $filters[] = "Gender: $gender_filter";
                        if ($date_from) $filters[] = "From: $date_from";
                        if ($date_to) $filters[] = "To: $date_to";
                        echo implode(" | ", $filters);
                    ?>
                    </p>
                <?php endif; ?>
                <hr>
            </div>
            
            <div style="overflow-x: auto;">
                <table id="printTable">
                    <thead>
                        <tr>
                            <th>S/N</th>
                            <th>Full Name</th>
                            <th>Agent Code</th>
                            <th>LGA</th>
                            <th>Ward</th>
                            <th>Polling Unit</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>NIN</th>
                            <th>Account Name</th>
                            <th>Bank</th>
                            <th>Account No</th>
                            <th>Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sn = $offset + 1;
                        $users_data = [];
                        $stmt = $conn->prepare($query);
                        if (!empty($params)) {
                            $stmt->bind_param($types, ...$params);
                        }
                        $stmt->execute();
                        $users_result = $stmt->get_result();
                        while ($user = $users_result->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $sn++; ?></td>
                            <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                            <td><strong><?php echo htmlspecialchars($user['agent_code']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['lga_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['ward']); ?></td>
                            <td><?php echo htmlspecialchars($user['polling_unit']); ?></td>
                            <td><?php echo $user['gender']; ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><?php echo htmlspecialchars($user['nin']); ?></td>
                            <td><?php echo htmlspecialchars($user['account_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['bank_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['account_number']); ?></td>
                            <td><?php echo date('d M Y H:i', strtotime($user['submitted_at'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($users_result->num_rows == 0): ?>
                        <tr>
                            <td colspan="13" style="text-align: center;">No records found</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&agent_code=<?php echo urlencode($agent_filter); ?>&lga=<?php echo urlencode($lga_filter); ?>&gender=<?php echo urlencode($gender_filter); ?>&date_from=<?php echo urlencode($date_from); ?>&date_to=<?php echo urlencode($date_to); ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal -->
    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close-modal" onclick="closeModal()">&times;</span>
                <h3><i class="fas fa-user-circle"></i> Coordinator Details</h3>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Details will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        // Charts
        const ctx1 = document.getElementById('genderChart').getContext('2d');
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: ['Male', 'Female'],
                datasets: [{
                    data: [<?php echo $genderStats['Male'] ?? 0; ?>, <?php echo $genderStats['Female'] ?? 0; ?>],
                    backgroundColor: ['#1976d2', '#c2185b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const ctx2 = document.getElementById('lgaChart').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($lgaStats, 'lga_name')); ?>,
                datasets: [{
                    label: 'Number of Registrations',
                    data: <?php echo json_encode(array_column($lgaStats, 'count')); ?>,
                    backgroundColor: '#2e7d32',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function showUsers() {
            document.getElementById('filtersSection').scrollIntoView({ behavior: 'smooth' });
        }

        function filterByAgent(agentCode) {
            document.getElementById('agentCodeFilter').value = agentCode;
            document.getElementById('filterForm').submit();
        }

        function printTable() {
            window.print();
        }

        function viewDetails(id) {
            fetch(`get_user.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const user = data.user;
                        document.getElementById('modalBody').innerHTML = `
                            <div class="detail-row">
                                <div class="detail-label">Full Name:</div>
                                <div class="detail-value">${escapeHtml(user.fullname)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Agent Code:</div>
                                <div class="detail-value"><strong>${escapeHtml(user.agent_code)}</strong></div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">LGA Code:</div>
                                <div class="detail-value">${escapeHtml(user.lga_code)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Local Government:</div>
                                <div class="detail-value">${escapeHtml(user.lga_name)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Ward:</div>
                                <div class="detail-value">${escapeHtml(user.ward)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Polling Unit:</div>
                                <div class="detail-value">${escapeHtml(user.polling_unit)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">VIN:</div>
                                <div class="detail-value">${escapeHtml(user.vin)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Gender:</div>
                                <div class="detail-value">${escapeHtml(user.gender)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Phone Number:</div>
                                <div class="detail-value">${escapeHtml(user.phone)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">NIN:</div>
                                <div class="detail-value">${escapeHtml(user.nin)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Account Name:</div>
                                <div class="detail-value">${escapeHtml(user.account_name)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Bank:</div>
                                <div class="detail-value">${escapeHtml(user.bank_name)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Account Number:</div>
                                <div class="detail-value">${escapeHtml(user.account_number)}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Submitted:</div>
                                <div class="detail-value">${new Date(user.submitted_at).toLocaleString()}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">IP Address:</div>
                                <div class="detail-value">${escapeHtml(user.ip_address || 'N/A')}</div>
                            </div>
                        `;
                        document.getElementById('detailsModal').style.display = 'flex';
                    }
                });
        }

        function closeModal() {
            document.getElementById('detailsModal').style.display = 'none';
        }

        function exportToCSV() {
            window.location.href = 'export.php?' + window.location.search.substring(1);
        }

        function escapeHtml(text) {
            if (!text) return 'N/A';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailsModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>