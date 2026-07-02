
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
    background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* MAIN CONTENT: Center container */
.main-content{
    flex:1; /* fill available space above footer */
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

/* CONTAINER */
.container{
    background: #ffffffcc;
    backdrop-filter: blur(12px);
    padding: 40px 30px;
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    max-width: 450px;
    width: 100%;
    text-align: center;
    animation: fadeIn 0.8s ease forwards;
}

/* HEADING */
.container h2{
    font-size: 28px;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 20px;
}

/* MESSAGE TEXT */
.container p{
    font-size: 16px;
    color: #475569;
    margin-bottom: 30px;
    background: #f0f9ff;
    padding: 15px 20px;
    border-radius: 12px;
    border-left: 5px solid #38bdf8;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* BUTTON */
.btn{
    display: inline-block;
    padding: 12px 25px;
    background: linear-gradient(135deg, #38bdf8, #2563eb);
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    border-radius: 10px;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(37,99,235,0.3);
}

.btn:hover{
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(37,99,235,0.4);
}

/* ANIMATION */
@keyframes fadeIn {
    0%{ opacity:0; transform: translateY(-20px);}
    100%{ opacity:1; transform: translateY(0);}
}

/* RESPONSIVE */
@media(max-width:500px){
    .container{
        padding: 30px 20px;
    }
    .btn{
        width: 100%;
    }
}

/* FOOTER */
footer{
    background: linear-gradient(135deg, #020617, #0f172a);
    color: #cbd5f5;
    padding: 25px 20px 15px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

/* top border glow */
footer::before{
    content: "";
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80%;
    height: 2px;
    background: linear-gradient(to right, transparent, #38bdf8, transparent);
}

/* copyright text */
footer p{
    font-size: 14px;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
    color: #94a3b8;
}

/* links container */
footer .footer-links{
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px;
    flex-wrap: wrap;
}

/* individual links */
footer .footer-links a{
    color: #38bdf8;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    position: relative;
    padding: 5px 0;
    transition: 0.3s;
}

/* underline animation */
footer .footer-links a::after{
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0%;
    height: 2px;
    background: #38bdf8;
    transition: 0.3s;
}

footer .footer-links a:hover::after{
    width: 100%;
}

footer .footer-links a:hover{
    color: #7dd3fc;
}

/* RESPONSIVE */
@media(max-width:500px){
    footer{
        padding: 20px 10px;
    }

    footer .footer-links{
        gap: 15px;
    }

    footer p{
        font-size: 13px;
    }
}</style>
<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'jobseeker'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

/* ===============================
   PROFILE COMPLETION CHECK
=================================*/
$user_check = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($user_check);

if(
    empty($user_data['name']) ||
    empty($user_data['skills']) ||
    empty($user_data['resume']) ||
    empty($user_data['phone']) ||
    empty($user_data['education']) ||
    empty($user_data['experience']) ||
    empty($user_data['location'])
){
    
    // 🔴 Save where user came from
    if(isset($_GET['job_id'])){
        $_SESSION['apply_job_id'] = $_GET['job_id'];
    }

    if(isset($_GET['internship_id'])){
        $_SESSION['apply_internship_id'] = $_GET['internship_id'];
    }

    $_SESSION['profile_error'] = "⚠️ Please complete your profile (Phone, Education,Experience,Location required)!";
    header("Location: jobseeker_profile.php");
    exit;
}/* ===============================
   APPLY FOR JOB
=================================*/
if(isset($_GET['job_id'])){
    $job_id = intval($_GET['job_id']);

    $check = mysqli_query($conn, "SELECT * FROM applications WHERE user_id='$user_id' AND job_id='$job_id'");
    
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO applications (user_id, job_id) VALUES ('$user_id','$job_id')");
        $message = "✅ Successfully applied for the job!";
    } else {
        $message = "⚠️ You have already applied for this job.";
    }
}

/* ===============================
   APPLY FOR INTERNSHIP
=================================*/
if(isset($_GET['internship_id'])){
    $internship_id = intval($_GET['internship_id']);

    $check = mysqli_query($conn, "SELECT * FROM applications WHERE user_id='$user_id' AND internship_id='$internship_id'");
    
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO applications (user_id, internship_id) VALUES ('$user_id','$internship_id')");
        $message = "✅ Successfully applied for the internship!";
    } else {
        $message = "⚠️ You have already applied for this internship.";
    }
}
?>

<div class="main-content">
    <div class="container">
        <h2>Application Status</h2>
        <p><?php echo $message; ?></p>
        <a href="my_applications.php" class="btn">View My Applications</a>
    </div>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> HireSmartPro. All Rights Reserved.</p>
    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </div>
</footer>