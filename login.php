<!--login--!>
<?php
session_start();
include("db.php");
$message = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // EMAIL VALIDATION
    if(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)){
        $message = "Invalid email format!";
    }

    // PASSWORD VALIDATION (same as register)
    elseif(!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[\W]).{6,}$/", $password)){
        $message = "Password must contain uppercase, lowercase, number, special character and be at least 6 characters!";
    }

    else{
        $email = mysqli_real_escape_string($conn, $email);

        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){
            $user = mysqli_fetch_assoc($result);

            if(password_verify($password, $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];

                if($user['role']=='jobseeker'){
                    header("Location: jobseeker_dashboard.php");
                    exit();
                }
                elseif($user['role']=='recruiter'){
                    header("Location: recruiter_dashboard.php");
                    exit();
                }
                elseif($user['role']=='admin'){
                    header("Location: admin_dashboard.php");
                    exit();
                }
            } else {
                $message = "Invalid Password!";
            }
        } else {
            $message = "Account not found!";
        }
    }
}?>

<!DOCTYPE html>
<html>
<head>
    <title>Job Portal | Login</title>
    <link rel="stylesheet" href="login.css">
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
.login-wrapper{
    width:850px;
    height:520px;
    display:flex;
    background:#ffffff;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 25px 60px rgba(0,0,0,0.18);
}
.login-wrapper{
    transition: 0.3s ease;
}

.login-wrapper:hover{
    transform: translateY(-5px);
}


/* Branding Section */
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

/* Login Section */
.login-box{
    width:55%;
    padding:60px 50px;
    display:flex;
    flex-direction:column;
background: #ffffff
    justify-content:center;
}

.login-box h2{
    font-size:26px;
    margin-bottom:5px;
    color:#1e293b;
}

.subtitle{
    font-size:14px;
    margin-bottom:30px;
    color:#64748b;
}

/* Error Message */
.error-msg{
    background:#fee2e2;
    color:#dc2626;
    padding:10px;
    border-radius:6px;
    margin-bottom:20px;
    font-size:14px;
    border:1px solid #fecaca;
}

/* Input */
.input-group{
    position:relative;
    margin-bottom:25px;
}

.input-group input{
    width:100%;
    padding:14px;
    border:1px solid #d1d5db;
    border-radius:8px;
    outline:none;
    font-size:14px;
    background:#f8fafc;
    transition:0.3s;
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

.input-group input:focus{
    border-color:#2563eb;
    background:#ffffff;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

.input-group input:focus + label,
.input-group input:valid + label{
    top:-8px;
    font-size:12px;
    color:#2563eb;
}

/* Button */
.login-btn{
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

.login-btn:hover{
    background:#1e40af;
}

/* Register */
.register-link{
    margin-top:20px;
    font-size:14px;
    color:#64748b;
}

.register-link a{
    color:#2563eb;
    text-decoration:none;
    font-weight:500;
}

.register-link a:hover{
    text-decoration:underline;
}

/* Responsive */
@media(max-width:900px){
    .login-wrapper{
        width:95%;
        flex-direction:column;
        height:auto;
    }

    .branding,
    .login-box{
        width:100%;
    }
}
</style>
</head>
<body>

<div class="login-wrapper">

    <!-- Left Branding Section -->
    <div class="branding">
        <h1>JobPortal</h1>
        <p>Professional Hiring & Recruitment Platform</p>
    </div>

    <!-- Right Login Section -->
    <div class="login-box">
        <h2>Log In</h2>
        <p class="subtitle">Access your account</p>

        <?php if($message){ ?>
            <div class="error-msg"><?php echo $message; ?></div>
        <?php } ?>

        <form method="post">
            <div class="input-group">
                <input type="email" name="email" required>
                <label>Email Address</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" name="login" class="login-btn">Login</button>
        </form>

        <div class="register-link">
            Don’t have an account?
            <a href="register.php">Register Here <a>
        </div>
    </div>

</div>

</body>
</html>
