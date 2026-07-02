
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
    background:#f4f7fb;
}

/* WRAPPER */
.page-wrapper{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:90vh;
    padding:30px 15px;
}

/* CONTAINER */
.container{
    width:700px;
    background:#ffffff;
    padding:40px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    border-top:6px solid #4f46e5;
}

/* HEADING */
.container h2{
    text-align:center;
    margin-bottom:30px;
    color:#1e293b;
    font-weight:600;
    letter-spacing:0.5px;
}

/* MESSAGE */
.container p{
    text-align:center;
    background:#e0f2fe;
    color:#0369a1;
    padding:12px;
    border-radius:8px;
    margin-bottom:25px;
    font-size:14px;
}

/* FORM GROUP */
form{
    display:flex;
    flex-direction:column;
}

/* INPUT BOX STYLE */
form input[type="text"],
form textarea{
    width:100%;
    padding:14px;
    border-radius:10px;
    border:1px solid #dbeafe;
    margin-bottom:20px;
    font-size:14px;
    background:#f9fafb;
    transition:0.3s;
}

/* FOCUS */
form input:focus,
form textarea:focus{
    border-color:#4f46e5;
    background:#ffffff;
    box-shadow:0 0 8px rgba(79,70,229,0.2);
    outline:none;
}

/* TEXTAREA */
form textarea{
    resize:none;
}

/* LABEL */
form label{
    font-size:14px;
    font-weight:500;
    margin-bottom:8px;
    color:#334155;
}

/* FILE INPUT */
form input[type="file"]{
    padding:10px;
    border-radius:8px;
    border:1px dashed #94a3b8;
    background:#f8fafc;
    margin-bottom:20px;
    cursor:pointer;
}

/* LOGO PREVIEW */
.logo-preview{
    text-align:center;
    margin-bottom:20px;
}

/* LOGO IMAGE */
.logo-preview img{
    width:110px;
    height:110px;
    border-radius:12px;
    object-fit:cover;
    border:2px solid #4f46e5;
    padding:5px;
    background:#fff;
    transition:0.3s;
}

/* HOVER */
.logo-preview img:hover{
    transform:scale(1.08);
}

/* BUTTON */
form button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#4f46e5;
    color:#fff;
    font-size:16px;
    font-weight:500;
    cursor:pointer;
    transition:0.3s;
}

/* BUTTON HOVER */
form button:hover{
    background:#4338ca;
    box-shadow:0 8px 20px rgba(79,70,229,0.3);
}

/* RESPONSIVE */
@media(max-width:768px){
    .container{
        width:100%;
        padding:25px;
    }
}
</style></style>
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
$message = "";

// Fetch company info
$sql = "SELECT * FROM users WHERE id='$recruiter_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Update company profile
// Update company profile
if(isset($_POST['update'])){
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Logo upload
    $upload_dir = "uploads/company_logos/";
    if(isset($_FILES['logo']) && $_FILES['logo']['name'] != ""){
        if(!is_dir($upload_dir)){
            mkdir($upload_dir, 0777, true);
        }

        $logo_name = time().'_'.basename($_FILES['logo']['name']);
        $target_file = $upload_dir . $logo_name;

        if(move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)){
            $logo_sql = ", company_logo='$logo_name'";
        } else {
            $message = "Failed to upload logo.";
            $logo_sql = "";
        }
    } else {
        $logo_sql = "";
    }

    $update_sql = "UPDATE users SET company_name='$company_name', description='$description' $logo_sql WHERE id='$recruiter_id'";
    if(mysqli_query($conn, $update_sql)){
        $message = "Company profile updated successfully!";
        $user['company_name'] = $company_name;
        $user['description'] = $description;
        if(isset($logo_name)) $user['company_logo'] = $logo_name;
    } else {
        $message = "Error: ".mysqli_error($conn);
    }
}

?>

<div class="page-wrapper">
    <div class="container">
        <h2>Company Profile</h2>

        <?php if($message) echo "<p>$message</p>"; ?>

        <form method="post" enctype="multipart/form-data">

            <input type="text" name="company_name" placeholder="Company Name"
                   value="<?php echo htmlspecialchars($user['company_name']); ?>" required>

            <textarea name="description" placeholder="Company Description" rows="5">
<?php echo htmlspecialchars($user['description']); ?>
            </textarea>

            <label>Company Logo:</label>

            <?php if(!empty($user['company_logo'])){ ?>
                <div class="logo-preview">
                    <img src="uploads/company_logos/<?php echo $user['company_logo'];?>">
                </div>
            <?php } ?>

            <input type="file" name="logo">

            <button type="submit" name="update">Update Profile</button>

        </form>
    </div>
</div>