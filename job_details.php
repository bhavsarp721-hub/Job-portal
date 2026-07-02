
<?php
session_start();
include("db.php");
include("header.php");

if(!isset($_GET['id'])){
    echo "<p>Invalid Job.</p>";
    include("footer.php");
    exit;
}

$job_id = intval($_GET['id']);

// Fetch job details
$sql = "SELECT j.*, u.company_name FROM jobs j JOIN users u ON j.recruiter_id = u.id WHERE j.id='$job_id'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)==0){
    echo "<p>Job not found.</p>";
    include("footer.php");
    exit;
}

$job = mysqli_fetch_assoc($result);
?>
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

/* WRAPPER */
.page-wrapper{
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:60px 15px;
}

/* MAIN CARD */
.container{
    width:100%;
    max-width:700px;
    background:#ffffff;
    padding:35px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    position:relative;
}

/* TOP BORDER */
.container::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:6px;
    background:linear-gradient(90deg,#4f46e5,#6366f1);
    border-radius:18px 18px 0 0;
}

/* TITLE */
.container h2{
    font-size:24px;
    color:#1e293b;
    margin-bottom:15px;
}

/* INFO TEXT */
.container p{
    font-size:14px;
    color:#475569;
    margin-bottom:10px;
    line-height:1.6;
}

/* STRONG LABEL */
.container p strong{
    color:#0f172a;
}

/* DESCRIPTION BOX */
.container p:last-of-type{
    background:#f8fafc;
    padding:15px;
    border-radius:10px;
    border-left:4px solid #6366f1;
}

/* APPLY BUTTON */
.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 24px;
    background:linear-gradient(135deg,#38bdf8,#2563eb); /* sky blue → blue */
    color:#000; /* 👈 BLACK TEXT */
    border:none;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    letter-spacing:0.3px;
    transition:all 0.3s ease;
}

/* HOVER */
.btn:hover{
    background:linear-gradient(135deg,#0ea5e9,#1d4ed8);
    color:#000; /* keep black on hover */
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(37,99,235,0.35);
}/* LOGIN LINK */

.container a{
    color:#4f46e5;
    text-decoration:none;
    font-weight:500;
}

.container a:hover{
    text-decoration:underline;
}

/* RESPONSIVE */
@media(max-width:600px){
    .container{
        padding:25px;
    }

    .container h2{
        font-size:20px;
    }
}
</style>
<div class="page-wrapper">
    <div class="container">
    <h2><?php echo htmlspecialchars($job['title']); ?></h2>
    <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
    <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
    <p><strong>Salary:</strong> ₹<?php echo number_format($job['salary']); ?> / <?php echo $job['package_type']; ?></p>
    <p><strong>Experience Required:</strong> <?php echo htmlspecialchars($job['experience_required']); ?></p>
    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>

    <?php if(isset($_SESSION['user_id']) && $_SESSION['role']=='jobseeker'){ ?>
        <a href="apply.php?job_id=<?php echo $job['id']; ?>" class="btn">Apply Now</a>
    <?php } else { ?>
        <p><a href="login.php">Login as Jobseeker to Apply</a></p>
    <?php } ?>
</div>
</div>
