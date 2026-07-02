<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* BODY */
body{
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
}

/* CONTAINER */
.container{
    width:95%;
    max-width:1150px;
    margin:50px auto;
    background:#ffffff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,0.08);
    border-top:6px solid #6366f1;
}

/* HEADING */
.container h2{
    text-align:center;
    margin-bottom:25px;
    color:#1e293b;
    font-weight:600;
}

/* SUCCESS MESSAGE */
.container p{
    text-align:center;
    background:#dcfce7;
    color:#166534;
    padding:10px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:14px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:12px;
}

/* HEADER */
table th{
    background:linear-gradient(135deg,#6366f1,#4f46e5);
    color:#fff;
    padding:14px;
    font-size:14px;
    text-align:left;
}

/* DATA */
table td{
    padding:12px;
    font-size:14px;
    color:#334155;
    border-bottom:1px solid #e2e8f0;
}

/* STRIPES */
table tr:nth-child(even){
    background:#f8fafc;
}

/* HOVER */
table tr:hover{
    background:#eef2ff;
    transition:0.3s;
}

/* SALARY STYLE */
table td:nth-child(4){
    font-weight:600;
    color:#16a34a;
}

/* PACKAGE BADGE */
table td:nth-child(5){
    font-weight:500;
    color:#2563eb;
}

/* ACTION LINKS */
table td a{
    text-decoration:none;
    font-size:13px;
    padding:6px 10px;
    border-radius:6px;
    margin-right:5px;
    transition:0.3s;
}

/* VIEW BUTTON */
table td a[href*="job_details"]{
    background:#0ea5e9;
    color:#fff;
}
table td:last-child{
    white-space: nowrap; /* prevents line break */
}
table td a[href*="job_details"]:hover{
    background:#0284c7;
}

/* DELETE BUTTON */
table td a[href*="delete"]{
    background:#ef4444;
    color:#fff;
}

table td a[href*="delete"]:hover{
    background:#dc2626;
}

/* RESPONSIVE */
@media(max-width:768px){
    table th, table td{
        font-size:12px;
        padding:8px;
    }

    .container{
        padding:20px;
    }
}
</style><?php
session_start();
include("db.php");
include("admin_header.php");

// Only admin can access
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

// Delete job
if(isset($_GET['delete'])){
    $job_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM jobs WHERE id='$job_id'");
    echo "<p style='color:green;'>Job deleted successfully!</p>";
}

// Fetch all jobs with recruiter info
$jobs = mysqli_query($conn, "SELECT j.*, u.company_name FROM jobs j JOIN users u ON j.recruiter_id=u.id ORDER BY j.created_at DESC");
?>

<div class="container">
    <h2>Manage Jobs</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Title</th>
            <th>Company</th>
            <th>Location</th>
            <th>Salary</th>
            <th>Package</th>
            <th>Experience</th>
            <th>Posted At</th>
            <th>Actions</th>
        </tr>
        <?php while($job = mysqli_fetch_assoc($jobs)){ ?>
        <tr>
            <td><?php echo htmlspecialchars($job['title']); ?></td>
            <td><?php echo htmlspecialchars($job['company_name']); ?></td>
            <td><?php echo htmlspecialchars($job['location']); ?></td>
            <td>₹<?php echo number_format($job['salary']); ?></td>
            <td><?php echo $job['package_type']; ?></td>
            <td><?php echo htmlspecialchars($job['experience_required']); ?></td>
            <td><?php echo date('d M Y', strtotime($job['created_at'])); ?></td>
            <td>
    <div class="actions">
        <a href="job_details.php?id=<?php echo $job['id']; ?>" target="_blank">View</a>
        <a href="admin_manage-jobs.php?delete=<?php echo $job['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </div>
</td>
        </tr>
        <?php } ?>
    </table>
</div>
