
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
    max-width:1150px;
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
    color:#065f46;
    font-weight:600;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-bottom:20px;
    padding:11px 22px;
    background:linear-gradient(135deg,#059669,#10b981);
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    font-weight:500;
    transition:0.3s;
}

.btn:hover{
    background:linear-gradient(135deg,#047857,#059669);
    transform:translateY(-2px);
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
    background:#059669;
    color:#fff;
    padding:13px;
    font-size:14px;
    text-align:left;
}

/* BODY */
table td{
    padding:13px;
    font-size:14px;
    color:#374151;
    border-bottom:1px solid #e5e7eb;
}

/* ROW STRIPES */
table tr:nth-child(even){
    background:#f9fafb;
}

/* HOVER EFFECT */
table tr:hover{
    background:#ecfdf5;
}

/* ACTION LINKS */
table td a{
    text-decoration:none;
    font-weight:500;
    margin-right:10px;
}

/* VIEW */
table td a:first-child{
    color:#2563eb;
}

table td a:first-child:hover{
    text-decoration:underline;
}

/* DELETE */
table td a:last-child{
    color:#dc2626;
}

table td a:last-child:hover{
    text-decoration:underline;
}

/* SUCCESS MESSAGE */
p{
    text-align:center;
    margin-bottom:15px;
    font-weight:500;
}

/* RESPONSIVE */
@media(max-width:768px){
    table, thead, tbody, th, td, tr{
        display:block;
    }

    table tr{
        margin-bottom:15px;
        padding:12px;
        border-radius:12px;
        background:#ffffff;
        box-shadow:0 5px 15px rgba(0,0,0,0.05);
    }

    table th{
        display:none;
    }

    table td{
        display:flex;
        justify-content:space-between;
        padding:10px;
        border:none;
        border-bottom:1px solid #eee;
    }

    table td::before{
        content:attr(data-label);
        font-weight:600;
        color:#065f46;
    }
}</style><?php
session_start();
include("db.php");
include("header.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter'){
    header("Location: login.php");
    exit;
}

$recruiter_id = $_SESSION['user_id'];

// Delete internship
if(isset($_GET['delete'])){
    $intern_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM internships WHERE id='$intern_id' AND recruiter_id='$recruiter_id'");
    echo "<p style='color:green;'>Internship deleted successfully!</p>";
}

// Fetch internships
$internships = mysqli_query($conn, "SELECT * FROM internships WHERE recruiter_id='$recruiter_id' ORDER BY created_at DESC");
?>

<div class="container">
    <h2>Manage Internships</h2>
    <a href="recruiter_post-internship.php" class="btn">Post New Internship</a>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Title</th>
            <th>Location</th>
            <th>Duration</th>
            <th>Type</th>
            <th>Stipend</th>
            <th>Posted At</th>
            <th>Actions</th>
        </tr>
        <?php while($intern = mysqli_fetch_assoc($internships)){ ?>
        <tr>
<td data-label="Title"><?php echo htmlspecialchars($intern['title']); ?></td>
<td data-label="Location"><?php echo htmlspecialchars($intern['location']); ?></td>
<td data-label="Duration"><?php echo $intern['duration_months']; ?> months</td>
<td data-label="Type"><?php echo ucfirst($intern['type']); ?></td>
<td data-label="Stipend">
    <?php echo $intern['type']=='paid' ? '₹'.number_format($intern['stipend']) : 'Unpaid'; ?>
</td>
<td data-label="Posted"><?php echo date('d M Y', strtotime($intern['created_at'])); ?></td>
<td data-label="Actions">
    <a href="internship_details.php?id=<?php echo $intern['id']; ?>">View</a>
    <a href="recruiter_manage-internships.php?delete=<?php echo $intern['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
        </tr>
        <?php } ?>
    </table>
</div>
