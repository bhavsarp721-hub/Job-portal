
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
    background: linear-gradient(135deg,#eef2ff,#fdf4ff);
}

/* CONTAINER */
.container{
    max-width:650px;
    margin:60px auto;
    background:#fff;
    padding:40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
    position:relative;
    overflow:hidden;
}

/* TOP DESIGN LINE */
.container::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:6px;
    background:linear-gradient(90deg,#7c3aed,#6366f1,#ec4899);
}

/* TITLE */
.container h2{
    text-align:center;
    margin-bottom:25px;
    color:#1e293b;
    font-weight:600;
}

/* SUCCESS MESSAGE */
.container p{
    text-align:center;
    margin-bottom:15px;
    font-weight:500;
    background:#ecfdf5;
    color:#16a34a;
    padding:10px;
    border-radius:8px;
}

/* FORM */
form{
    display:flex;
    flex-direction:column;
}

/* LABEL */
form label{
    font-size:13px;
    margin-bottom:5px;
    color:#475569;
    font-weight:500;
}

/* INPUTS */
form input,
form select,
form textarea{
    width:100%;
    padding:12px 14px;
    margin-bottom:18px;
    border:1px solid #e2e8f0;
    border-radius:10px;
    font-size:14px;
    transition:0.3s;
    background:#f8fafc;
}

/* FOCUS EFFECT */
form input:focus,
form select:focus,
form textarea:focus{
    border-color:#7c3aed;
    background:#fff;
    box-shadow:0 0 0 3px rgba(124,58,237,0.15);
}

/* TEXTAREA */
textarea{
    resize:none;
}

/* SELECT */
select{
    cursor:pointer;
}

/* BUTTON */
button{
    padding:13px;
    background:linear-gradient(135deg,#7c3aed,#6366f1);
    color:#fff;
    border:none;
    border-radius:12px;
    font-size:15px;
    font-weight:500;
    cursor:pointer;
    transition:0.3s;
}

/* BUTTON HOVER */
button:hover{
    background:linear-gradient(135deg,#6d28d9,#4f46e5);
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(124,58,237,0.3);
}

/* PLACEHOLDER */
::placeholder{
    color:#94a3b8;
}

/* INPUT ICON STYLE (optional future use) */
input::placeholder,
textarea::placeholder{
    font-size:13px;
}

/* RESPONSIVE */
@media(max-width:600px){
    .container{
        margin:20px;
        padding:25px;
    }
}</style><?php
session_start();
include("db.php");
include("header.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter'){
    header("Location: login.php");
    exit;
}

$recruiter_id = $_SESSION['user_id'];
$message = "";

if(isset($_POST['post_job'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    $package_type = $_POST['package_type'];
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO jobs (recruiter_id,title,location,salary,package_type,experience_required,description,created_at) 
            VALUES ('$recruiter_id','$title','$location','$salary','$package_type','$experience','$description',NOW())";
    if(mysqli_query($conn, $sql)){
        $message = "Job posted successfully!";
    } else {
        $message = "Error: ".mysqli_error($conn);
    }
}
?>

<div class="container">
    <h2>Post New Job</h2>
    <?php if($message) echo "<p style='color:green;'>$message</p>"; ?>
    <form method="post">
        <label>Job Title</label>
<input type="text" name="title" required>

<label>Location</label>
<input type="text" name="location" required>
        <input type="number" name="salary" placeholder="Salary" required>

<select name="package_type" required>
    <option value="">Select Package</option>
    <option value="monthly">Monthly</option>
    <option value="yearly">Yearly</option>
</select>

<input type="text" name="experience" placeholder="Experience Required" required>

<textarea name="description" placeholder="Job Description" rows="5" required></textarea>
        <button type="submit" name="post_job">Post Job</button>
    </form>
</div>
