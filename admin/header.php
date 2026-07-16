<?php
/**
 * ============================================================
 * ADMIN HEADER
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

if (!defined('FOODIE_ACCESS')) {
    require_once __DIR__ . '/../config/config.php';
}

if (!isset($_SESSION['admin_id'])) {
    redirect('admin/login.php');
}

$admin = $_SESSION['admin_data'];
$pending_orders = getTableCount('orders', 'status = ?', ['pending']);
$unread_messages = getTableCount('contact_messages', 'is_read = ?', [0]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Admin CSS -->
    <style>
        :root {
            --admin-primary: #ff6b35;
            --admin-secondary: #2c3e50;
            --admin-success: #28a745;
            --admin-danger: #dc3545;
            --admin-warning: #ffc107;
            --admin-info: #17a2b8;
            --admin-dark: #1a1a2e;
            --admin-light: #f8f9fa;
            --admin-sidebar-width: 280px;
            --admin-header-height: 70px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fa;
            color: #333;
            overflow-x: hidden;
        }
        
        /* Admin Layout */
        .admin-dashboard {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: var(--admin-sidebar-width);
            background: linear-gradient(180deg, var(--admin-dark) 0%, #16213e 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        
        .admin-sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .admin-sidebar-brand .logo-icon {
            width: 45px;
            height: 45px;
            background: var(--admin-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        
        .admin-sidebar-brand .logo-text {
            font-size: 1.5rem;
            font-weight: 800;
        }
        
        .admin-sidebar-brand .logo-accent {
            color: var(--admin-primary);
        }
        
        .admin-sidebar-nav {
            padding: 1rem 0;
        }
        
        .admin-sidebar-section {
            padding: 0.5rem 1.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 1rem;
        }
        
        .admin-sidebar-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.875rem 1.5rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .admin-sidebar-link:hover,
        .admin-sidebar-link.active {
            background: rgba(255, 107, 53, 0.1);
            color: white;
        }
        
        .admin-sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--admin-primary);
        }
        
        .admin-sidebar-link i {
            width: 20px;
            text-align: center;
        }
        
        .admin-sidebar-link .badge {
            margin-left: auto;
            background: var(--admin-primary);
            color: white;
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--admin-sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }
        
        /* Admin Header */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .admin-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--admin-dark);
            margin: 0;
        }
        
        .admin-subtitle {
            color: #6c757d;
            margin: 0.25rem 0 0;
        }
        
        /* Stats Grid */
        .admin-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .admin-stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .admin-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .admin-stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .admin-stat-icon.bg-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .admin-stat-icon.bg-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .admin-stat-icon.bg-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .admin-stat-icon.bg-warning { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        
        .admin-stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--admin-dark);
            margin: 0;
        }
        
        .admin-stat-label {
            color: #6c757d;
            margin: 0.25rem 0;
            font-size: 0.9rem;
        }
        
        .admin-stat-change {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .admin-stat-change.positive {
            color: var(--admin-success);
        }
        
        /* Admin Cards */
        .admin-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .admin-card-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--admin-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .admin-card-title i {
            color: var(--admin-primary);
        }
        
        .admin-card-body {
            padding: 1.5rem;
        }
        
        /* Admin Table */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table thead {
            background: #f8f9fa;
        }
        
        .admin-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #495057;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .admin-table td {
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
            color: #495057;
        }
        
        .admin-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #cfe2ff; color: #084298; }
        .status-preparing { background: #e0cffc; color: #432874; }
        .status-out_for_delivery { background: #d1e7dd; color: #0f5132; }
        .status-delivered { background: #d1e7dd; color: #0f5132; }
        .status-cancelled { background: #f8d7da; color: #842029; }
        
        /* Top Foods List */
        .top-foods-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .top-food-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem;
            border-radius: 10px;
            transition: background 0.3s ease;
        }
        
        .top-food-item:hover {
            background: #f8f9fa;
        }
        
        .top-food-rank {
            width: 30px;
            height: 30px;
            background: var(--admin-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
        }
        
        .top-food-image {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            object-fit: cover;
        }
        
        .top-food-info {
            flex: 1;
        }
        
        .top-food-name {
            font-weight: 600;
            color: var(--admin-dark);
            margin: 0 0 0.25rem;
            font-size: 0.95rem;
        }
        
        .top-food-stats {
            font-size: 0.8rem;
            color: #6c757d;
            margin: 0;
        }
        
        /* Quick Actions */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .quick-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 12px;
            text-decoration: none;
            color: var(--admin-dark);
            transition: all 0.3s ease;
        }
        
        .quick-action-btn:hover {
            background: var(--admin-primary);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
        }
        
        .quick-action-btn i {
            font-size: 2rem;
        }
        
        .quick-action-btn span {
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        /* Buttons */
        .btn {
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: var(--admin-primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: #e85a2a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-icon {
            width: 35px;
            height: 35px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
        
        .btn-sm {
            padding: 0.375rem 0.875rem;
            font-size: 0.875rem;
        }
        
        /* Form Controls */
        .form-control,
        .form-select {
            padding: 0.5rem 1rem;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus,
        .form-select:focus {
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25);
        }
        
        .form-select-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }
        
        /* Responsive */
        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            
            .admin-sidebar.show {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .admin-stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
