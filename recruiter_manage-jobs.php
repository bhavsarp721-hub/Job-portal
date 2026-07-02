
<!DOCTYPE html>
<html>
<head>
<title>Manage Jobs</title>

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
    background: linear-gradient(135deg,#eef2ff,#f8fafc);
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:50px auto;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* HEADING */
.container h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
    color:#1e293b;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-bottom:20px;
    padding:10px 20px;
    background:linear-gradient(135deg,#4f46e5,#7c3aed);
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    font-weight:500;
    transition:0.3s ease;
}

.btn:hover{
    transform:translateY(-2px);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
}

table th{
    background:#4f46e5;
    color:#fff;
    padding:12px;
    text-align:left;
}

table td{
    padding:12px;
    border-bottom:1px solid #e2e8f0;
}

table tr:hover{
    background:#f1f5f9;
}

/* LINKS */
.actions a{
    text-decoration:none;
    margin-right:10px;
    font-weight:500;
}

.view{
    color:#16a34a;
}

.delete{
    color:#dc2626;
}

/* RESPONSIVE */
@media(max-width:768px){
    table, thead, tbody, th, td, tr{
        display:block;
    }

    table tr{
        margin-bottom:15px;
        padding:10px;
        border-radius:10px;
        background:#fff;
        box-shadow:0 5px 15px rgba(0,0,0,0.05);
    }

    table th{
        display:none;
    }

    table td{
        display:flex;
        justify-content:space-between;
        border:none;
        border-bottom:1px solid #eee;
    }

    table td::before{
        content:attr(data-label);
        font-weight:600;
    }
}
</style>

</head>
<body>

<?php
session_start();
include("db.php");
include("header.php");

// Only recruiter can access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter'){
    header("Location: login.php");
    exit;
}

$recruiter_id = $_SESSION['user_id'];

// Delete job
if(isset($_GET['delete'])){
    $job_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM jobs WHERE id='$job_id' AND recruiter_id='$recruiter_id'");
    echo "<p style='color:green;text-align:center;'>Job deleted successfully!</p>";
}

// Fetch jobs
$jobs = mysqli_query($conn, "SELECT * FROM jobs WHERE recruiter_id='$recruiter_id' ORDER BY created_at DESC");
?>

<div class="container">
    <h2>Manage Jobs</h2>
    <a href="recruiter_post-job.php" class="btn">Post New Job</a>

    <table>
        <tr>
            <th>Title</th>
            <th>Location</th>
            <th>Salary</th>
            <th>Package</th>
            <th>Experience</th>
            <th>Posted</th>
            <th>Actions</th>
        </tr>

        <?php while($job = mysqli_fetch_assoc($jobs)){ ?>
        <tr>
            <td data-label="Title"><?php echo htmlspecialchars($job['title']); ?></td>
            <td data-label="Location"><?php echo htmlspecialchars($job['location']); ?></td>
            <td data-label="Salary">₹<?php echo number_format($job['salary']); ?></td>
            <td data-label="Package"><?php echo htmlspecialchars($job['package_type']); ?></td>
            <td data-label="Experience"><?php echo htmlspecialchars($job['experience_required']); ?></td>
            <td data-label="Posted"><?php echo date('d M Y', strtotime($job['created_at'])); ?></td>

            <!-- FIXED ACTION COLUMN -->
            <td data-label="Actions" class="actions">
                <a href="job_details.php?id=<?php echo $job['id']; ?>" class="view">View</a>
                <a href="recruiter_manage-jobs.php?delete=<?php echo $job['id']; ?>" 
                   class="delete"
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>
