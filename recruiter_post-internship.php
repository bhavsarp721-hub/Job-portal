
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
    background: linear-gradient(135deg,#ecfeff,#f0fdf4);
}

/* CONTAINER */
.container{
    max-width:650px;
    margin:60px auto;
    background:#ffffff;
    padding:40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
    position:relative;
    overflow:hidden;
}

/* TOP BAR */
.container::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:6px;
    background:linear-gradient(90deg,#10b981,#059669,#06b6d4);
}

/* TITLE */
.container h2{
    text-align:center;
    margin-bottom:25px;
    color:#065f46;
    font-weight:600;
}

/* MESSAGE */
.container p{
    text-align:center;
    margin-bottom:15px;
    font-weight:500;
    background:#ecfdf5;
    color:#059669;
    padding:10px;
    border-radius:8px;
}

/* FORM */
form{
    display:flex;
    flex-direction:column;
}

/* INPUTS */
form input,
form select,
form textarea{
    width:100%;
    padding:12px 14px;
    margin-bottom:18px;
    border:1px solid #d1fae5;
    border-radius:10px;
    font-size:14px;
    background:#f9fffb;
    transition:0.3s;
    outline:none;
}

/* FOCUS EFFECT */
form input:focus,
form select:focus,
form textarea:focus{
    border-color:#10b981;
    background:#ffffff;
    box-shadow:0 0 0 3px rgba(16,185,129,0.15);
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
    background:linear-gradient(135deg,#10b981,#06b6d4);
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
    background:linear-gradient(135deg,#059669,#0891b2);
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(16,185,129,0.3);
}

/* PLACEHOLDER */
::placeholder{
    color:#94a3b8;
}

/* RESPONSIVE */
@media(max-width:600px){
    .container{
        margin:20px;
        padding:25px;
    }
}</style>
<?php
session_start();
include("db.php");
include("header.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter'){
    header("Location: login.php");
    exit;
}

$recruiter_id = $_SESSION['user_id'];
$message = "";

if(isset($_POST['post_internship'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $duration = intval($_POST['duration']);
    $type = $_POST['type'];
    $stipend = intval($_POST['stipend']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO internships (recruiter_id,title,location,duration_months,type,stipend,description,created_at)
            VALUES ('$recruiter_id','$title','$location','$duration','$type','$stipend','$description',NOW())";
    if(mysqli_query($conn, $sql)){
        $message = "Internship posted successfully!";
    } else {
        $message = "Error: ".mysqli_error($conn);
    }
}
?>

<div class="container">
    <h2>Post New Internship</h2>
    <?php if($message) echo "<p style='color:green;'>$message</p>"; ?>
    <form method="post">
    <input type="text" name="title" placeholder="Internship Title" required>
    <input type="text" name="location" placeholder="Location" required>
    <input type="number" name="duration" placeholder="Duration (months)" required>

    <select name="type" required>
        <option value="">Select Type</option>
        <option value="paid">Paid</option>
        <option value="unpaid">Unpaid</option>
    </select>

    <input type="number" name="stipend" placeholder="Stipend (if paid, else 0)" value="0">

    <textarea name="description" placeholder="Internship Description" rows="5" required></textarea>

    <button type="submit" name="post_internship">Post Internship</button>
</form>
</div>
