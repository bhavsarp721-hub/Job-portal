<?php
session_start();
include("db.php");

// Only logged-in jobseeker or recruiter can post
if(!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['jobseeker','recruiter'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['content']) && !empty(trim($_POST['content']))){
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $user_id = $_SESSION['user_id'];

    $insert = mysqli_query($conn, "INSERT INTO posts (user_id, content, created_at) VALUES ('$user_id', '$content', NOW())");

    if($insert){
        header("Location: " . $_SERVER['HTTP_REFERER']); // go back to previous page
        exit;
    } else {
        echo "Error posting: " . mysqli_error($conn);
    }
} else {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
?>
