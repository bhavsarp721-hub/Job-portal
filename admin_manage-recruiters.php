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
    background:linear-gradient(135deg,#f8fafc,#e0f7fa);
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
    border-top:6px solid #0ea5e9;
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

/* TABLE HEADER */
table th{
    background:linear-gradient(135deg,#0ea5e9,#0284c7);
    color:#fff;
    padding:14px;
    font-size:14px;
    text-align:left;
}

/* TABLE DATA */
table td{
    padding:12px;
    font-size:14px;
    color:#334155;
    border-bottom:1px solid #e2e8f0;
    vertical-align:middle;
}

/* ROW STRIPES */
table tr:nth-child(even){
    background:#f0f9ff;
}

/* HOVER EFFECT */
table tr:hover{
    background:#e0f2fe;
    transition:0.3s;
}

/* COMPANY LOGO */
table img{
    height:45px;
    width:45px;
    object-fit:cover;
    border-radius:8px;
    border:2px solid #e0f2fe;
    transition:0.3s;
}

table img:hover{
    transform:scale(1.1);
}

/* DELETE BUTTON */
table td a{
    background:#ef4444;
    color:#fff;
    padding:6px 12px;
    border-radius:6px;
    font-size:13px;
    text-decoration:none;
    transition:0.3s;
}

/* DELETE HOVER */
table td a:hover{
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

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

// Delete recruiter
if(isset($_GET['delete'])){
    $recruiter_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM users WHERE id='$recruiter_id' AND role='recruiter'");
    echo "<p style='color:green;'>Recruiter deleted successfully!</p>";
}

// Fetch recruiters
$recruiters = mysqli_query($conn, "SELECT * FROM users WHERE role='recruiter' ORDER BY created_at DESC");
?>

<div class="container">
    <h2>Manage Recruiters</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Company Name</th>
            <th>Email</th>
            
            
            <th>Logo</th>
            <th>Joined At</th>
            <th>Actions</th>
        </tr>
        <?php while($r = mysqli_fetch_assoc($recruiters)){ ?>
        <tr>
            <td><?php echo htmlspecialchars($r['company_name']); ?></td>
            <td><?php echo htmlspecialchars($r['email']); ?></td>
            
            <td>
    <?php if(!empty($r['company_logo'])){ ?>
        <img src="uploads/company_logos/<?php echo $r['company_logo']; ?>">
    <?php } else { ?>
        <span style="color:#94a3b8;">No Logo</span>
    <?php } ?>
</td>
            <td><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
            <td>
                <a href="admin_manage-recruiters.php?delete=<?php echo $r['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
