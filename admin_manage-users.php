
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
    background:linear-gradient(135deg,#f1f5f9,#e0f2fe);
}

/* CONTAINER */
.container{
    width:95%;
    max-width:1100px;
    margin:50px auto;
    background:#ffffff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,0.08);
}

/* HEADING */
.container h2{
    text-align:center;
    margin-bottom:25px;
    color:#0f172a;
    font-weight:600;
}

/* SUCCESS MESSAGE */
.container p{
    text-align:center;
    background:#dcfce7;
    color:#166534;
    padding:10px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:14px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:12px;
}

/* HEADER */
table th{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    color:#fff;
    font-size:14px;
    padding:12px;
    text-align:left;
}

/* ROWS */
table td{
    padding:12px;
    font-size:14px;
    color:#334155;
    border-bottom:1px solid #e2e8f0;
}

/* ZEBRA STRIPES */
table tr:nth-child(even){
    background:#f8fafc;
}

/* HOVER ROW */
table tr:hover{
    background:#e0f2fe;
    transition:0.3s;
}

/* RESUME LINK */
table a{
    color:#2563eb;
    text-decoration:none;
    font-weight:500;
}

table a:hover{
    text-decoration:underline;
}

/* DELETE BUTTON */
table td a[href*="delete"]{
    background:#ef4444;
    color:#fff;
    padding:6px 12px;
    border-radius:6px;
    font-size:13px;
    text-decoration:none;
    transition:0.3s;
}

/* DELETE HOVER */
table td a[href*="delete"]:hover{
    background:#dc2626;
}

/* RESPONSIVE */
@media(max-width:768px){
    table th, table td{
        font-size:12px;
        padding:8px;
    }

    .container{
        padding:20px;
    }
}
</style><?php
session_start();
include("db.php");
include("admin_header.php");

// Only admin can access
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

// Delete user
if(isset($_GET['delete'])){
    $user_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM users WHERE id='$user_id' AND role='jobseeker'");
    echo "<p style='color:green;'>User deleted successfully!</p>";
}

// Fetch jobseekers
$users = mysqli_query($conn, "SELECT * FROM users WHERE role='jobseeker' ORDER BY created_at DESC");
?>

<div class="container">
    <h2>Manage Jobseekers</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Skills</th>
            <th>Resume</th>
            <th>Joined At</th>
            <th>Actions</th>
        </tr>
        <?php while($user = mysqli_fetch_assoc($users)){ ?>
        <tr>
            <td><?php echo htmlspecialchars($user['name']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo htmlspecialchars($user['skills']); ?></td>
            <td>
               <a href="uploads/resumes/<?php echo $user['resume']; ?>" 
               target="_blank">
               📄 <?php echo $user['resume']; ?>

            </td>
            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
            <td>
                <a href="admin_manage-users.php?delete=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
