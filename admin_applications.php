<?php
session_start();
include("db.php");
include("admin_header.php");

// Only admin access
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Handle approve / reject
if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve' || $action === 'reject') {
        $status = ($action === 'approve') ? 'approved' : 'rejected';
        mysqli_query($conn, "UPDATE applications SET status='$status' WHERE id=$id");
    }

    header("Location: admin_applications.php");
    exit;
}

// Fetch applications including skills
$sql = "
SELECT 
    a.id,
    u.name AS jobseeker_name,
    u.email,
    u.skills,
    u.phone,
    u.education,
    u.experience,
    u.location,
    CASE WHEN a.job_id IS NOT NULL THEN 'Job' ELSE 'Internship' END AS application_type,
    IFNULL(j.title, i.title) AS position_title,
    IFNULL(rc.company_name, ri.company_name) AS company_name,
    COALESCE(a.status, 'applied') AS status,
    a.applied_at
FROM applications a
INNER JOIN users u ON a.user_id = u.id
LEFT JOIN jobs j ON a.job_id = j.id
LEFT JOIN users rc ON j.recruiter_id = rc.id
LEFT JOIN internships i ON a.internship_id = i.id
LEFT JOIN users ri ON i.recruiter_id = ri.id
ORDER BY a.applied_at DESC
";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("SQL ERROR: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin – Applications</title>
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
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:20px auto;
    padding:20px;
    background:#fff;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
}

/* HEADING */
h2{
    text-align:center;
    margin-bottom:30px;
    font-weight:600;
    color:#1e293b;
    letter-spacing:0.5px;
}

/* TABLE */
table{
    width:100%;
 table-layout:fixed;   /* ⭐ VERY IMPORTANT */
    word-wrap:break-word;
    border-collapse:collapse;
    border-spacing:0 10px; /* spacing between rows */
}

/* TABLE HEADER */
th{
    background:linear-gradient(135deg,#4f46e5,#6366f1);
    color:#fff;
    padding:8px;
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:0.5px;
    text-align:center;
}

/* ROW CARD STYLE */
tbody tr{
    background:#f9fafb;
    transition:0.3s;
}

tbody tr:hover{
    background:#eef2ff;
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* CELLS */
td{
    padding:8px;
    font-size:11px;
  word-break:break-word;
    color:#334155;
    text-align:center;
}

/* ROUND CORNERS */
tbody tr td:first-child{
    border-top-left-radius:12px;
    border-bottom-left-radius:12px;
}
tbody tr td:last-child{
    border-top-right-radius:12px;
    border-bottom-right-radius:12px;
}

/* STATUS */
.status{
    padding:4px 6px;
    border-radius:20px;
    font-size:10px;
    font-weight:600;
}

/* STATUS COLORS */
.applied{
    background:#dbeafe;
    color:#1d4ed8;
}
.approved{
    background:#dcfce7;
    color:#166534;
}
.rejected{
    background:#fee2e2;
    color:#991b1b;
}

/* SKILLS BADGES */
.skills-badge{
    display:block;
    background:#e0f2fe;
    color:#0369a1;
    padding:3px 6px;
    border-radius:20px;
    font-size:10px;
    margin:2px 0;
}

/* ACTION BUTTONS (ONE LINE FIXED) */
.action-cell{
    display:flex;
    flex-direction:column;   /* ⭐ stack buttons vertically */
    justify-content:center;
    align-items:center;
    gap:4px;
}/* BUTTON BASE */
.btn{
    padding:4px 10px;
    border-radius:25px;
    font-size:10px;
    font-weight:500;
    text-decoration:none;
    transition:0.3s;
    white-space:nowrap;
}

/* APPROVE BUTTON */
.approve{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#fff;
}
.approve:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(34,197,94,0.4);
}

/* REJECT BUTTON */
.reject{
    background:linear-gradient(135deg,#ef4444,#dc2626);
    color:#fff;
}
.reject:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(239,68,68,0.4);
}

/* DATE */
td:last-child{
    font-size:11px;
    color:#64748b;
}

/* EMPTY ROW */
td[colspan]{
    padding:20px;
    font-weight:500;
    color:#64748b;
}

/* RESPONSIVE */
@media(max-width:900px){
    th, td{
        font-size:11px;
        padding:8px;
    }
    .container{
        padding:15px;
    }
}</style>
</head>
<body>
<div class="container">
    <h2>All Job & Internship Applications</h2>
    <table>
        <tr>
            <th>#</th>
<th>Jobseeker</th>
<th>Email</th>
<th>Skills</th>
<th>Phone</th>
<th>Education</th>
<th>Experience</th>
<th>Location</th>
<th>Type</th>
<th>Title</th>
<th>Company</th>
<th>Status</th>
<th>Action</th>
<th>Applied On</th>
        </tr>

        <?php
        if(mysqli_num_rows($result) > 0){
            $i = 1;
            while($row = mysqli_fetch_assoc($result)){
                $status = strtolower(trim($row['status']));
        ?>
      <tr>
    <td><?= $i++; ?></td>
    <td><?= htmlspecialchars($row['jobseeker_name']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>

    <!-- Skills -->
    <td>
        <?php 
        $skills = array_filter(array_map('trim', explode(',', $row['skills'])));
        foreach($skills as $skill){
            echo '<span class="skills-badge">'.htmlspecialchars($skill).'</span>';
        }
        ?>
    </td>

    <!-- Extra Fields -->
    <td><?= htmlspecialchars($row['phone']); ?></td>
    <td><?= htmlspecialchars($row['education']); ?></td>
    <td><?= htmlspecialchars($row['experience']); ?></td>
    <td><?= htmlspecialchars($row['location']); ?></td>

    <!-- Job Details -->
    <td><?= $row['application_type']; ?></td>
    <td><?= htmlspecialchars($row['position_title']); ?></td>
    <td><?= htmlspecialchars($row['company_name']); ?></td>

    <!-- Status -->
    <td class="status <?= $status; ?>">
        <?= ucfirst($status); ?>
    </td>

    <!-- Action -->
    <td class="action-cell">
        <?php if($status === 'applied'){ ?>
            <a class="btn approve" href="?action=approve&id=<?= $row['id']; ?>">Approve</a>
            <a class="btn reject" href="?action=reject&id=<?= $row['id']; ?>">Reject</a>
        <?php } else { ?>
            —
        <?php } ?>
    </td>

    <!-- Date -->
    <td><?= date("d M Y, h:i A", strtotime($row['applied_at'])); ?></td>
</tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="14" style="text-align:center;">No applications found</td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>


