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

// Handle subscription selection
if(isset($_POST['subscribe'])){
    $plan = $_POST['plan'];
    $amount = $plan == 'monthly' ? 500 : 5000;
    $expiry = $plan == 'monthly' ? date('Y-m-d', strtotime('+1 month')) : date('Y-m-d', strtotime('+1 year'));

    mysqli_query($conn, "UPDATE users SET subscription_plan='$plan', subscription_expiry='$expiry' WHERE id='$recruiter_id'");
    $message = "Subscribed successfully to $plan plan. Amount: ₹$amount";
}
?>

<div class="container">
    <h2>Subscription Plans</h2>
    <?php if($message) echo "<p style='color:green;'>$message</p>"; ?>
    <form method="post">
        <label>Select Plan:</label><br>
        <input type="radio" name="plan" value="monthly" required> Monthly - ₹500<br>
        <input type="radio" name="plan" value="yearly" required> Yearly - ₹5000<br><br>
        <button type="submit" name="subscribe">Subscribe</button>
    </form>
</div>
