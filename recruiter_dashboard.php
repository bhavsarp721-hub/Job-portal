
<style>
/* GOOGLE FONT */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* BACKGROUND */
body{
    background: linear-gradient(135deg, #e0f2fe, #f8fafc);
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:40px auto;
    padding:20px;
}

/* HEADING */
.container h2{
    font-size:24px;
    margin-bottom:20px;
    color:#0f172a;
}

/* CARDS WRAPPER */
.cards{
    display:flex;
    gap:25px;
    flex-wrap:wrap;
}

/* CARD DESIGN */
.card{
    flex:1;
    min-width:280px;
    padding:25px;
    border-radius:18px;
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    text-align:center;
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

/* TOP BORDER EFFECT */
.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:4px;
    background: linear-gradient(90deg, #2563eb, #60a5fa);
}

/* HOVER EFFECT */
.card:hover{
    transform: translateY(-10px) scale(1.02);
}

/* CARD TITLE */
.card h3{
    margin-bottom:10px;
    color:#1e293b;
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
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    transition:0.3s;
}

.btn:hover{
    background: linear-gradient(135deg, #1d4ed8, #2563eb);
}

/* POST SECTION */
form{
    margin-top:15px;
}

/* TEXTAREA */
textarea{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #cbd5f5;
    outline:none;
    font-size:14px;
    transition:0.3s;
}

textarea:focus{
    border-color:#2563eb;
    box-shadow:0 0 10px rgba(37,99,235,0.2);
}

/* POST BUTTON */
button{
    margin-top:10px;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color:#fff;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background: linear-gradient(135deg, #020617, #0f172a);
}

/* RESPONSIVE */
@media(max-width:768px){
    .cards{
        flex-direction:column;
    }
}</style><?php
session_start();
include("db.php");
include("header.php");

// Only recruiter can access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter'){
    header("Location: login.php");
    exit;
}

$recruiter_id = $_SESSION['user_id'];

// Count posted jobs
$jobs_count_query = "SELECT COUNT(*) as total FROM jobs WHERE recruiter_id='$recruiter_id'";
$jobs_count = mysqli_fetch_assoc(mysqli_query($conn, $jobs_count_query))['total'];

// Count posted internships
$internships_count_query = "SELECT COUNT(*) as total FROM internships WHERE recruiter_id='$recruiter_id'";
$internships_count = mysqli_fetch_assoc(mysqli_query($conn, $internships_count_query))['total'];

// Count total applicants (jobs + internships)
$applicants_count_query = "
SELECT 
    (SELECT COUNT(*) FROM applications a 
     JOIN jobs j ON a.job_id=j.id 
     WHERE j.recruiter_id='$recruiter_id')
  +
    (SELECT COUNT(*) FROM applications a 
     JOIN internships i ON a.internship_id=i.id 
     WHERE i.recruiter_id='$recruiter_id') AS total_applicants
";

$applicants_count = mysqli_fetch_assoc(mysqli_query($conn, $applicants_count_query))['total_applicants'];
?>

<div class="container">
    <h2>Welcome to Recruiter Dashboard</h2>
    <div class="cards">
    <div class="card">
        <h3>Posted Jobs</h3>
        <p><?php echo $jobs_count; ?></p>
        <a href="recruiter_manage-jobs.php" class="btn">Manage Jobs</a>
    </div>

    <div class="card">
        <h3>Posted Internships</h3>
        <p><?php echo $internships_count; ?></p>
        <a href="recruiter_manage-internships.php" class="btn">Manage Internships</a>
    </div>

    <div class="card">
        <h3>Total Applicants</h3>
        <p><?php echo $applicants_count; ?></p>
        <a href="recruiter_applicants.php" class="btn">View Applicants</a>
    </div>
</div>
    <h2 style="margin-top:40px;">Post to Community</h2>
    <form action="create_post.php" method="POST">
        <textarea name="content" placeholder="Share hiring updates or tips..." required style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; min-height:100px;"></textarea>
        <button type="submit" class="btn" style="margin-top:10px; padding:8px 15px; background:#0f172a; color:#fff; border:none; border-radius:5px;">Post</button>
    </form>
</div>

<?php include("footer.php"); ?>
