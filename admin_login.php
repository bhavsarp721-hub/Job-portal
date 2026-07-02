
<?php
session_start();
include("db.php");

$message = "";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']); //admin123@gmail.com
    $password = md5($_POST['password']); // MD5 because admin inserted with MD5  // admin123

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='admin' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $admin = mysqli_fetch_assoc($result);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="admin_login.css">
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
    background:#f4f6f9;
}

/* Wrapper */
.wrapper{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Form Box */
.form-box{
    width:380px;
    background:#ffffff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.form-box h2{
    text-align:center;
    margin-bottom:30px;
    font-weight:600;
    color:#333;
}

/* Error */
.error-msg{
    background:#ffe5e5;
    color:#d8000c;
    padding:10px;
    border-radius:6px;
    margin-bottom:20px;
    text-align:center;
    font-size:14px;
}

/* Input */
.input-group{
    position:relative;
    margin-bottom:25px;
}

.input-group input{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:6px;
    outline:none;
    font-size:14px;
    transition:0.3s;
}

.input-group label{
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    background:#ffffff;
    padding:0 5px;
    color:#777;
    font-size:13px;
    transition:0.3s;
    pointer-events:none;
}

.input-group input:focus{
    border-color:#007bff;
}

.input-group input:focus + label,
.input-group input:valid + label{
    top:-8px;
    font-size:11px;
    color:#007bff;
}

/* Button */
.btn{
    width:100%;
    padding:12px;
    background:#007bff;
    color:#ffffff;
    border:none;
    border-radius:6px;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#0056b3;
}
</style>
</head>
<body>

<div class="wrapper">
    <div class="form-box">

        <h2>Admin Login</h2>

        <?php if($message){ ?>
            <div class="error-msg"><?php echo $message; ?></div>
        <?php } ?>

        <form method="post">

            <div class="input-group">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" name="login" class="btn">Login</button>

        </form>

    </div>
</div>

</body>
</html>
