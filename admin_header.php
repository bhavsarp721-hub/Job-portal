<?php
// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    
    <style>
        /* Simple admin header styling */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .admin-header {
            background-color: #1f2937; /* Dark header */
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }
        .admin-header .logo {
            font-size: 22px;
            font-weight: bold;
        }
        .admin-header nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 16px;
            transition: 0.3s;
        }
        .admin-header nav a:hover {
            color: #38bdf8; /* Light blue hover */
        }
        @media(max-width:768px){
            .admin-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .admin-header nav {
                margin-top: 10px;
            }
            .admin-header nav a {
                display: block;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="logo">Admin Panel</div>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_about.php">About</a>
            <a href="admin_contact.php">Contact</a>
            <a href="admin_logout.php">Logout</a>
        </nav>
    </header>
