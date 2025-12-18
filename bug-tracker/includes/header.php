<?php
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug Tracker System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --sidebar-width: 250px;
            --navbar-height: 60px;
        }
        
        body {
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            padding-top: 20px;
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .sidebar .logo {
            padding: 20px;
            text-align: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 25px;
            margin: 5px 15px;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, #3498db 0%, #2980b9 100%);
            color: white;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            min-height: 100vh;
            background: #f8f9fa;
        }
        
        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 15px 30px;
            margin: -20px -20px 20px -20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-navbar h4 {
            margin: 0;
            color: #2c3e50;
        }
        
        /* Cards */
        .stat-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card .card-body {
            padding: 25px;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        /* Table Styles */
        .table-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 25px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="bi bi-bug-fill"></i> Bug Tracker
        </div>
        <nav class="nav flex-column mt-4">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
             <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects-list.php' ? 'active' : ''; ?>" href="projects-list.php">
                <i class="bi bi-check2-square"></i> Projects-List
            </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'developers-list.php' ? 'active' : ''; ?>" href="developers-list.php">
                <i class="bi bi-people"></i> Developers
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'bugs-list.php' ? 'active' : ''; ?>" href="bugs-list.php">
                <i class="bi bi-bug"></i> Bugs
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                <i class="bi bi-bar-chart"></i> Reports
            </a>
           
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-navbar">
            <h4><i class="bi bi-<?php 
                $page = basename($_SERVER['PHP_SELF']);
                if($page == 'dashboard.php') echo 'speedometer2';
                elseif($page == 'bugs-list.php' || strpos($page, 'bug') !== false) echo 'bug';
                elseif($page == 'developers-list.php' || strpos($page, 'developer') !== false) echo 'people';
                elseif($page == 'reports.php') echo 'bar-chart';
                else echo 'file-text';
            ?>"></i> <?php 
                if($page == 'dashboard.php') echo 'Dashboard';
                elseif($page == 'bugs-list.php') echo 'Bugs Management';
                elseif($page == 'add-bug.php') echo 'Add New Bug';
                elseif($page == 'edit-bug.php') echo 'Edit Bug';
                elseif($page == 'view-bug.php') echo 'Bug Details';
                elseif($page == 'developers-list.php') echo 'Developers Management';
                elseif($page == 'add-developer.php') echo 'Add Developer';
                elseif($page == 'edit-developer.php') echo 'Edit Developer';
                elseif($page == 'projects-list.php') echo 'Projects-List';
                elseif($page == 'reports.php') echo 'Reports & Analytics';
                else echo 'Bug Tracker System';
            ?></h4>
            <div>
                <span class="badge bg-primary"><i class="bi bi-clock"></i> <?php echo date('F d, Y'); ?></span>
            </div>
        </div>