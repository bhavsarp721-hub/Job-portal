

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
    background:#eef2f7;
}

/* MAIN CONTAINER */
.container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
}

/* HEADING */
.container h2{
    color:#1e293b;
    margin-bottom:20px;
    font-weight:600;
}

/* CARD GRID */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
    gap:20px;
    margin-bottom:40px;
}

/* CARD DESIGN */
.card{
    background:#ffffff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 8px 25px rgba(0,0,0,0.06);
    position:relative;
    overflow:hidden;
    transition:0.3s;
}

/* CARD TOP COLOR LINE */
.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:5px;
    background:linear-gradient(90deg,#2563eb,#7c3aed);
}

/* HOVER EFFECT */
.card:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}

/* CARD TITLE */
.card h3{
    color:#475569;
    margin-bottom:10px;
    font-size:16px;
}

/* COUNT NUMBER */
.card p{
    font-size:32px;
    font-weight:600;
    color:#2563eb;
    margin-bottom:15px;
}

/* BUTTON */
.btn{
    display:inline-block;
    padding:10px 18px;
    background:#2563eb;
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

/* BUTTON HOVER */
.btn:hover{
    background:#1d4ed8;
}

/* COMMUNITY POST BOX */
form{
    background:#ffffff;
    padding:20px;
    border-radius:14px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

/* TEXTAREA */
form textarea{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #cbd5e1;
    resize:none;
    font-size:14px;
    transition:0.3s;
}

/* FOCUS */
form textarea:focus{
    border-color:#2563eb;
    outline:none;
    box-shadow:0 0 6px rgba(37,99,235,0.2);
}

/* POST BUTTON */
form .btn{
    margin-top:10px;
    width:120px;
    text-align:center;
}

/* RESPONSIVE */
@media(max-width:600px){
    .container{
        width:95%;
    }
}
</style><?php
session_start();
include("db.php");
include("header.php");

// Only jobseeker can access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'jobseeker'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch count of applied jobs
$applied_jobs = mysqli_query($conn, "SELECT COUNT(*) as total FROM applications WHERE user_id='$user_id' AND job_id IS NOT NULL");
$applied_jobs_count = mysqli_fetch_assoc($applied_jobs)['total'];

// Fetch count of applied internships
$applied_internships = mysqli_query($conn, "SELECT COUNT(*) as total FROM applications WHERE user_id='$user_id' AND internship_id IS NOT NULL");
$applied_internships_count = mysqli_fetch_assoc($applied_internships)['total'];
?>


<div class="container">
    <h2>Welcome to Jobseeker Dashboard</h2>
    <div class="cards">
        <div class="card">
            <h3>Applied Jobs</h3>
            <p><?php echo $applied_jobs_count; ?></p>
            <a href="my_applications.php" class="btn">View Applications</a>
        </div>
        <div class="card">
            <h3>Applied Internships</h3>
            <p><?php echo $applied_internships_count; ?></p>
            <a href="my_applications.php" class="btn">View Applications</a>
        </div>


    </div>

    
	<h2>Post to Community</h2>
<form action="create_post.php" method="POST">
    <textarea name="content" placeholder="Share your career tips or experience..." required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;"></textarea>
    <button type="submit" class="btn" style="margin-top:10px;">Post</button>
</form>


</div>
<?php include("footer.php"); ?>
