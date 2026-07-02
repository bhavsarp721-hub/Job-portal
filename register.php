<!--register--!>
<?php
session_start();
include("db.php");
$message = "";

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // NAME VALIDATION (only letters + spaces)
    if(!preg_match("/^[a-zA-Z ]{3,50}$/", $name)){
        $message = "Name must contain only letters and be 3-50 characters long.";
    }

    // EMAIL VALIDATION
    elseif(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)){
        $message = "Invalid email format.";
    }

    // PASSWORD VALIDATION
    elseif(!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[\W]).{6,}$/", $password)){
        $message = "Password must be at least 6 characters and include uppercase, lowercase, number, and special character.";
    }

    else{
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);

        // Check if email exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        
        if(mysqli_num_rows($check) > 0){
            $message = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name,email,password,role) 
                    VALUES ('$name','$email','$hashed_password','$role')";

            if(mysqli_query($conn, $sql)){
                $message = "Registration successful. <a href='login.php'>Login here</a>.";
            } else {
                $message = "Error: ".mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Job Portal | Register</title>
    <link rel="stylesheet" href="register.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #e0f2fe, #dbeafe, #f0f9ff);
}

/* Main Wrapper */
.register-wrapper{
    width:900px;
    height:580px;
    display:flex;
    background:#ffffff;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 25px 60px rgba(0,0,0,0.15);
}

/* Branding */
.branding{
    width:45%;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color:#ffffff;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:40px;
}

.branding h1{
    font-size:32px;
    margin-bottom:15px;
    letter-spacing:1px;
}

.branding p{
    font-size:15px;
    opacity:0.9;
}

/* Register Section */
.register-box{
    width:55%;
    padding:50px 50px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.register-box h2{
    font-size:26px;
    margin-bottom:5px;
    color:#1e293b;
}

.subtitle{
    font-size:14px;
    margin-bottom:25px;
    color:#64748b;
}

/* Message */
.error-msg{
    background:#fee2e2;
    color:#dc2626;
    padding:10px;
    border-radius:6px;
    margin-bottom:20px;
    font-size:14px;
    border:1px solid #fecaca;
}

/* Input Group */
.input-group{
    position:relative;
    margin-bottom:22px;
}

.input-group input,
.input-group select{
    width:100%;
    padding:14px;
    border:1px solid #d1d5db;
    border-radius:8px;
    outline:none;
    font-size:14px;
    background:#f8fafc;
    transition:0.3s;
}

/* Remove default select arrow styling */
.input-group select{
    appearance:none;
    cursor:pointer;
}

.input-group label{
    position:absolute;
    top:50%;
    left:15px;
    transform:translateY(-50%);
    font-size:13px;
    color:#64748b;
    transition:0.3s;
    background:#ffffff;
    padding:0 5px;
    pointer-events:none;
}

/* Focus Effect */
.input-group input:focus,
.input-group select:focus{
    border-color:#2563eb;
    background:#ffffff;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

.input-group input:focus + label,
.input-group input:valid + label,
.input-group select:focus + label,
.input-group select:valid + label{
    top:-8px;
    font-size:12px;
    color:#2563eb;
}

/* Button */
.register-btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:8px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color:#ffffff;
    font-size:15px;
    font-weight:500;
    cursor:pointer;
    transition:0.3s;
}

.register-btn:hover{
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
}

/* Login Link */
.login-link{
    margin-top:20px;
    font-size:14px;
    color:#64748b;
}

.login-link a{
    color:#2563eb;
    text-decoration:none;
    font-weight:500;
}

.login-link a:hover{
    text-decoration:underline;
}

/* Responsive */
@media(max-width:900px){
    .register-wrapper{
        width:95%;
        height:auto;
        flex-direction:column;
    }

    .branding,
    .register-box{
        width:100%;
    }
}
</style>
</head>
<body>

<div class="register-wrapper">

    <!-- Left Branding Section -->
    <div class="branding">
        <h1>JobPortal</h1>
        <p>Professional Hiring & Recruitment Platform</p>
    </div>

    <!-- Right Register Section -->
    <div class="register-box">
        <h2>Create Account</h2>
        <p class="subtitle">Join our platform</p>

        <?php if($message){ ?>
            <div class="error-msg"><?php echo $message; ?></div>
        <?php } ?>

        <form method="post">

            <div class="input-group">
                <input type="text" name="name" required>
                <label>Full Name</label>
            </div>

            <div class="input-group">
                <input type="email" name="email" required>
                <label>Email Address</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <div class="input-group">
                <select name="role" required>
                    <option value="" disabled selected></option>
                    <option value="jobseeker">Jobseeker</option>
                    <option value="recruiter">Recruiter</option>
                </select>
                <label>Select Role</label>
            </div>

            <button type="submit" name="register" class="register-btn">Register</button>
        </form>

        <div class="login-link">
            Already have an account?
            <a href="login.php">Log In</a>
        </div>
    </div>

</div>

</body>
</html>
