
<?php
session_start();
include("db.php");
include("admin_header.php");

// Only admin can access
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

// Count total users
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='jobseeker'"))['total'];

// Count total recruiters
$total_recruiters = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='recruiter'"))['total'];

// Count total jobs
$total_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs"))['total'];

// Count total internships
$total_internships = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM internships"))['total'];

// Count total applications
$total_applications = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM applications"))['total'];
?>

<style>
/* ================== RESET ================== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

/* ================== BODY ================== */
body {
    background-color: #f4f6f8;
    color: #1f2937;
}

/* ================== CONTAINER ================== */
.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

/* ================== DASHBOARD TITLE ================== */
.container h2 {
    font-size: 28px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 25px;
    text-align: center;
}

/* ================== CARDS GRID ================== */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

/* ================== SINGLE CARD ================== */
.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
    overflow: hidden;
}

/* Hover effect */
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Card title */
.card h3 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 12px;
    color: #0f172a;
}

/* Card number */
.card p {
    font-size: 28px;
    font-weight: 700;
    color: #38bdf8; /* Light Blue */
    margin-bottom: 15px;
}

/* Button inside card */
.card .btn {
    display: inline-block;
    padding: 8px 16px;
    background-color: #0f172a;
    color: white;
    text-decoration: none;
    font-weight: 500;
    border-radius: 6px;
    transition: 0.3s;
}

/* Button hover effect */
.card .btn:hover {
    background-color: #38bdf8;
    color: #0f172a;
}

/* Optional: small shadow background effect */
.card::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 50%;
    top: -25%;
    left: -25%;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    opacity: 0.05;
    transform: rotate(25deg);
    pointer-events: none;
}

/* ================== RESPONSIVE ================== */
@media(max-width:768px){
    .cards {
        grid-template-columns: 1fr;
    }
    .container h2 {
        font-size: 24px;
    }
}
</style>

<div class="container">
    <h2>Admin Dashboard</h2>
    <div class="cards">
        <div class="card">
            <h3>Total Jobseekers</h3>
            <p><?php echo $total_users; ?></p>
            <a href="admin_manage-users.php" class="btn">Manage Users</a>
        </div>
        <div class="card">
            <h3>Total Recruiters</h3>
            <p><?php echo $total_recruiters; ?></p>
            <a href="admin_manage-recruiters.php" class="btn">Manage Recruiters</a>
        </div>
        <div class="card">
            <h3>Total Jobs</h3>
            <p><?php echo $total_jobs; ?></p>
            <a href="admin_manage-jobs.php" class="btn">Manage Jobs</a>
        </div>
        <div class="card">
            <h3>Total Internships</h3>
            <p><?php echo $total_internships; ?></p>
            <a href="admin_manage-internships.php" class="btn">Manage Internships</a>
        </div>
        <div class="card">
            <h3>Total Applications</h3>
            <p><?php echo $total_applications; ?></p>
        </div>
	 <div class="card">
            <h3>Report</h3>
            
            <a href="admin_reports.php" class="btn">Report</a>
        </div>
 <div class="card">
            <h3>Applicable</h3>
            <a href="admin_applications.php" class="btn">Manage Applicants</a>
        </div>
    </div>
</div>
