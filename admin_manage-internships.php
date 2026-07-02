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
    background:linear-gradient(135deg,#ecfeff,#f0f9ff);
}

/* CONTAINER */
.container{
    width:95%;
    max-width:1150px;
    margin:50px auto;
    background:#ffffff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,0.08);
    border-top:6px solid #06b6d4;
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
    border-radius:12px;
    overflow:hidden;
}

/* HEADER */
table th{
    background:linear-gradient(135deg,#06b6d4,#0ea5e9);
    color:#fff;
    padding:14px;
    font-size:14px;
    text-align:left;
}

/* DATA */
table td{
    padding:12px;
    font-size:14px;
    color:#334155;
    border-bottom:1px solid #e2e8f0;
}

/* STRIPES */
table tr:nth-child(even){
    background:#f0f9ff;
}

/* HOVER */
table tr:hover{
    background:#e0f2fe;
    transition:0.3s;
}

/* TYPE BADGE */
table td:nth-child(5){
    font-weight:500;
}

table td:nth-child(5)::before{
    content:"";
}

/* PAID / UNPAID COLORS */
table td:nth-child(5){
    color:#2563eb;
}

/* STIPEND STYLE */
table td:nth-child(6){
    font-weight:600;
    color:#16a34a;
}

/* ACTIONS WRAPPER */
.actions{
    display:flex;
    gap:8px;
    align-items:center;
}

/* BUTTONS */
.actions a{
    text-decoration:none;
    font-size:13px;
    padding:6px 10px;
    border-radius:6px;
    transition:0.3s;
    color:#fff;
}

/* VIEW */
.actions a[href*="internship_details"]{
    background:#0ea5e9;
}

.actions a[href*="internship_details"]:hover{
    background:#0284c7;
}

/* DELETE */
.actions a[href*="delete"]{
    background:#ef4444;
}

.actions a[href*="delete"]:hover{
    background:#dc2626;
}

/* PREVENT LINE BREAK */
table td:last-child{
    white-space:nowrap;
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

// Delete internship
if(isset($_GET['delete'])){
    $intern_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM internships WHERE id='$intern_id'");
    echo "<p style='color:green;'>Internship deleted successfully!</p>";
}

// Fetch all internships with recruiter info
$internships = mysqli_query($conn, "SELECT i.*, u.company_name FROM internships i JOIN users u ON i.recruiter_id=u.id ORDER BY i.created_at DESC");
?>

<div class="container">
    <h2>Manage Internships</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Title</th>
            <th>Company</th>
            <th>Location</th>
            <th>Duration</th>
            <th>Type</th>
            <th>Stipend</th>
            <th>Posted At</th>
            <th>Actions</th>
        </tr>
        <?php while($intern = mysqli_fetch_assoc($internships)){ ?>
        <tr>
            <td><?php echo htmlspecialchars($intern['title']); ?></td>
            <td><?php echo htmlspecialchars($intern['company_name']); ?></td>
            <td><?php echo htmlspecialchars($intern['location']); ?></td>
            <td><?php echo $intern['duration_months']; ?> months</td>
            <td><?php echo ucfirst($intern['type']); ?></td>
            <td><?php echo $intern['type']=='paid' ? '₹'.number_format($intern['stipend']) : 'Unpaid'; ?></td>
            <td><?php echo date('d M Y', strtotime($intern['created_at'])); ?></td>
            <td>
    <div class="actions">
        <a href="internship_details.php?id=<?php echo $intern['id']; ?>" target="_blank">View</a>
        <a href="admin_manage-internships.php?delete=<?php echo $intern['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </div>
</td>
        </tr>
        <?php } ?>
    </table>
</div>
