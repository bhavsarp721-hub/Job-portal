<?php
/* Admin Reports Page - Smart Recruitment System */

session_start();
include("db.php");
include("admin_header.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

/* ===== SUMMARY DATA ===== */
$total_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM jobs"))['total'];
$total_internships = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM internships"))['total'];
$total_applications = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM applications"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Reports</title>

<style>

/* ===== GOOGLE FONT ===== */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* ===== BODY ===== */
body{
    background: linear-gradient(135deg,#eef2ff,#f1f5f9);
}

/* ===== CONTAINER ===== */
.report-container{
    max-width:1200px;
    margin:40px auto;
    padding:20px;
}

/* ===== TITLE ===== */
.report-container h2{
    text-align:center;
    font-size:30px;
    color:#1e293b;
    margin-bottom:30px;
}

/* ===== SUMMARY ===== */
.summary{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    text-align:center;
}

.card h4{
    color:#64748b;
    margin-bottom:10px;
}

.card p{
    font-size:26px;
    font-weight:600;
    color:#2563eb;
}

/* ===== REPORT CARD ===== */
.report-card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    margin-bottom:25px;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

.report-card h3{
    margin-bottom:15px;
    color:#0f172a;
    border-left:5px solid #2563eb;
    padding-left:10px;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2563eb;
    color:#fff;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #e2e8f0;
}

tr:hover{
    background:#f1f5f9;
}

/* ===== NO DATA ===== */
.no-data{
    background:#fee2e2;
    color:#b91c1c;
    padding:12px;
    border-radius:6px;
    text-align:center;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    table,thead,tbody,th,td,tr{
        display:block;
    }

    thead{
        display:none;
    }

    tr{
        margin-bottom:10px;
        background:#fff;
        padding:10px;
        border-radius:8px;
    }

    td{
        display:flex;
        justify-content:space-between;
    }

    td::before{
        content:attr(data-label);
        font-weight:600;
    }
}

</style>

</head>

<body>

<div class="report-container">

    <h2>Admin Reports Dashboard</h2>

    <!-- ===== SUMMARY ===== -->
    <div class="summary">
        <div class="card">
            <h4>Total Jobs</h4>
            <p><?php echo $total_jobs; ?></p>
        </div>

        <div class="card">
            <h4>Total Internships</h4>
            <p><?php echo $total_internships; ?></p>
        </div>

        <div class="card">
            <h4>Total Applications</h4>
            <p><?php echo $total_applications; ?></p>
        </div>
    </div>

    <!-- ===== JOB REPORT ===== -->
    <div class="report-card">
        <h3>Applications per Job</h3>

        <?php
        $job_reports = mysqli_query($conn, "
            SELECT j.title, COUNT(a.id) as total_applications 
            FROM jobs j 
            LEFT JOIN applications a ON j.id = a.job_id 
            GROUP BY j.id 
            ORDER BY total_applications DESC
        ");

        if(mysqli_num_rows($job_reports) > 0){ ?>
            <table>
                <tr>
                    <th>Job Title</th>
                    <th>Total Applications</th>
                </tr>

                <?php while($r = mysqli_fetch_assoc($job_reports)){ ?>
                <tr>
                    <td data-label="Job Title"><?php echo htmlspecialchars($r['title']); ?></td>
                    <td data-label="Applications"><?php echo $r['total_applications']; ?></td>
                </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p class="no-data">No job applications found.</p>
        <?php } ?>
    </div>

    <!-- ===== INTERNSHIP REPORT ===== -->
    <div class="report-card">
        <h3>Applications per Internship</h3>

        <?php
        $intern_reports = mysqli_query($conn, "
            SELECT i.title, COUNT(a.id) as total_applications 
            FROM internships i 
            LEFT JOIN applications a ON i.id = a.internship_id 
            GROUP BY i.id 
            ORDER BY total_applications DESC
        ");

        if(mysqli_num_rows($intern_reports) > 0){ ?>
            <table>
                <tr>
                    <th>Internship Title</th>
                    <th>Total Applications</th>
                </tr>

                <?php while($r = mysqli_fetch_assoc($intern_reports)){ ?>
                <tr>
                    <td data-label="Internship"><?php echo htmlspecialchars($r['title']); ?></td>
                    <td data-label="Applications"><?php echo $r['total_applications']; ?></td>
                </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p class="no-data">No internship applications found.</p>
        <?php } ?>
    </div>

</div>

</body>
</html>