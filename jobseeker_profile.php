
<?php
session_start();
include("db.php");
include("header.php");

// Only jobseeker can access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'jobseeker'){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// Fetch user info
$user_sql = "SELECT * FROM users WHERE id='$user_id'";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

// Update profile
if(isset($_POST['update'])){
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
$skills     = mysqli_real_escape_string($conn, $_POST['skills']);
$phone      = mysqli_real_escape_string($conn, $_POST['phone']);
$education  = mysqli_real_escape_string($conn, $_POST['education']);
$experience = mysqli_real_escape_string($conn, $_POST['experience']);
$location   = mysqli_real_escape_string($conn, $_POST['location']);
    $resume_sql = "";

    // Resume upload
    if(isset($_FILES['resume']) && $_FILES['resume']['name'] != ""){
        $allowed = ['pdf','doc','docx'];
        $file_name = $_FILES['resume']['name'];
        $file_tmp  = $_FILES['resume']['tmp_name'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)){
            $resume_name = time().'_'.$file_name;
            $upload_path = "uploads/resumes/";

            // Create folder if not exists
            if(!is_dir($upload_path)){
                mkdir($upload_path, 0777, true);
            }

            if(move_uploaded_file($file_tmp, $upload_path.$resume_name)){
                $resume_sql = ", resume='$resume_name'";
            } else {
                $message = "Resume upload failed!";
            }
        } else {
            $message = "Only PDF, DOC, DOCX files allowed!";
        }
    }

   $update_sql = "UPDATE users SET 
    name='$name',
    skills='$skills',
    phone='$phone',
    education='$education',
    experience='$experience',
    location='$location'
    $resume_sql
WHERE id='$user_id'";

    if(mysqli_query($conn, $update_sql)){
    $message = "Profile updated successfully!";

    // ✅ Redirect back to apply
    if(isset($_SESSION['apply_job_id'])){
        $job_id = $_SESSION['apply_job_id'];
        unset($_SESSION['apply_job_id']);
        header("Location: apply.php?job_id=$job_id");
        exit;
    }

    if(isset($_SESSION['apply_internship_id'])){
        $internship_id = $_SESSION['apply_internship_id'];
        unset($_SESSION['apply_internship_id']);
        header("Location: apply.php?internship_id=$internship_id");
        exit;
    }
}
}
?>

<!-- CSS -->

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
    background:#f1f5f9;
   
}

/* CENTER WRAPPER */

   .page-wrapper{
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:40px 15px;
}

/* CARD CONTAINER */
.container{
margin-top:40;
    width:100%;
    max-width:520px;
    background:#ffffff;
    padding:30px 30px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border-top:5px solid #4f46e5;
}

/* HEADING */
.container h2{
    text-align:center;
    margin-bottom:25px;
    color:#1e293b;
    font-weight:600;
}

/* MESSAGE */
.message{
    text-align:center;
    background:#dcfce7;
    color:#166534;
    padding:10px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:14px;
}

/* FORM */
form{
    display:flex;
    flex-direction:column;
}

/* LABEL */
form label{
    font-size:13px;
    font-weight:500;
    color:#475569;
    margin-bottom:6px;
}

/* INPUT FIELDS */
form input[type="text"],
form input[type="file"]{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #d1d5db;
    margin-bottom:18px;
    font-size:14px;
    background:#f9fafb;
    transition:0.3s;
}

/* FILE INPUT STYLE */
form input[type="file"]{
    border:1px dashed #9ca3af;
    background:#f8fafc;
    cursor:pointer;
}

/* FOCUS EFFECT */
form input:focus{
    border-color:#4f46e5;
    background:#ffffff;
    box-shadow:0 0 0 3px rgba(79,70,229,0.15);
    outline:none;
}

/* RESUME LINK */
.resume-link{
    display:inline-block;
    background:#eef2ff;
    color:#4f46e5;
    padding:7px 12px;
    border-radius:6px;
    font-size:13px;
    text-decoration:none;
    margin-bottom:12px;
}

.resume-link:hover{
    background:#e0e7ff;
}

/* BUTTON */
form button{
    width:100%;
    padding:13px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#4f46e5,#6366f1);
    color:#fff;
    font-size:15px;
    font-weight:500;
    cursor:pointer;
    transition:0.3s;
}

/* BUTTON HOVER */
form button:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(79,70,229,0.3);
}

/* RESPONSIVE */
@media(max-width:600px){
    .container{
        padding:20px;
    }
}
</style>

<!-- HTML -->
<div class="page-wrapper">
    <div class="container">

        <h2>My Profile</h2>

<?php 
if(isset($_SESSION['profile_error'])){
    echo "<div class='message' style='background:#fee2e2;color:#b91c1c;'>
            ".$_SESSION['profile_error']."
          </div>";
    unset($_SESSION['profile_error']);
}
?>



        <?php if($message) echo "<div class='message'>$message</div>"; ?>

        <form method="post" enctype="multipart/form-data">

            <label>Full Name</label>
            <input type="text" name="name"
                   value="<?php echo htmlspecialchars($user['name']); ?>" required>

            <label>Skills</label>
            <input type="text" name="skills"
                   placeholder="Skills (comma separated)"
                   value="<?php echo htmlspecialchars($user['skills'] ?? ''); ?>">
	    <label>Phone Number</label>
<input type="text" name="phone"
       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">

<label>Education</label>
<input type="text" name="education"
       value="<?php echo htmlspecialchars($user['education'] ?? ''); ?>">

<label>Experience</label>
<input type="text" name="experience"
       placeholder="Fresher / 1 year / 2 years"
       value="<?php echo htmlspecialchars($user['experience'] ?? ''); ?>">

<label>Location</label>
<input type="text" name="location"
       value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>">

            <label>Resume (PDF / DOC / DOCX)</label>

            <?php if(!empty($user['resume'])){ ?>
                <a class="resume-link"
                   href="uploads/resumes/<?php echo $user['resume']; ?>"
                   target="_blank">
                   📄 View Resume
                </a>
            <?php } ?>

            <input type="file" name="resume">

            <button type="submit" name="update">Update Profile</button>

        </form>

    </div>
</div>

<?php include("footer.php"); ?>

