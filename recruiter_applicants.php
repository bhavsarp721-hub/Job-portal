
<!DOCTYPE html>
<html>
<head>
<title>Applicants</title>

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
    background: linear-gradient(135deg,#eef2ff,#fdf4ff);
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:50px auto;
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
}

/* TITLE */
h2{
    text-align:center;
    margin-bottom:25px;
    color:#1e293b;
}

/* SECTION TITLE */
h3{
    margin-top:30px;
    margin-bottom:15px;
    color:#7c3aed;
    border-left:5px solid #7c3aed;
    padding-left:10px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    border-radius:12px;
    overflow:hidden;
    margin-bottom:20px;
}

/* HEADER */
table th{
    background:linear-gradient(135deg,#7c3aed,#6366f1);
    color:#fff;
    padding:12px;
    text-align:left;
}

/* BODY */
table td{
    padding:12px;
    border-bottom:1px solid #eee;
}

/* STRIPES */
table tr:nth-child(even){
    background:#fafafa;
}

/* HOVER */
table tr:hover{
    background:#f3f4f6;
}

/* SKILL TAG */
.skill{
    display:inline-block;
    background:#ede9fe;
    color:#5b21b6;
    padding:5px 10px;
    margin:3px;
    border-radius:20px;
    font-size:12px;
}

/* STATUS */
.status{
    font-weight:600;
}

.pending{ color:#f59e0b; }
.accepted{ color:#16a34a; }
.rejected{ color:#dc2626; }

/* EMPTY TEXT */
p{
    text-align:center;
    color:#64748b;
}

/* RESPONSIVE */
@media(max-width:768px){
    table, thead, tbody, th, td, tr{
        display:block;
    }

    table tr{
        margin-bottom:15px;
        padding:10px;
        background:#fff;
        border-radius:12px;
        box-shadow:0 5px 15px rgba(0,0,0,0.05);
    }

    table th{
        display:none;
    }

    table td{
        display:flex;
        justify-content:space-between;
        border:none;
        border-bottom:1px solid #eee;
    }

    table td::before{
        content:attr(data-label);
        font-weight:600;
        color:#7c3aed;
    }
}
/* STATUS BASE */
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    text-transform:capitalize;
    display:inline-block;
}

/* ===== PENDING (all variations) ===== */
.pending, .Pending, .PENDING{
    background:#fff7ed;
    color:#ea580c;
    border:1px solid #fdba74;
}

/* ===== ACCEPTED / APPROVED ===== */
.accepted, .Accepted, .ACCEPTED,
.approve, .Approve, .APPROVE,
.approved, .Approved, .APPROVED,
.accept, .Accept, .ACCEPT{
    background:#ecfdf5;
    color:#16a34a;
    border:1px solid #86efac;
}

/* ===== REJECTED ===== */
.rejected, .Rejected, .REJECTED,
.reject, .Reject, .REJECT{
    background:#fef2f2;
    color:#dc2626;
    border:1px solid #fca5a5;
}

/* ===== SHORTLISTED ===== */
.shortlisted, .Shortlisted{
    background:#eff6ff;
    color:#2563eb;
    border:1px solid #93c5fd;
}

/* ===== INTERVIEW ===== */
.interview, .Interview{
    background:#faf5ff;
    color:#9333ea;
    border:1px solid #d8b4fe;
}
/* ===== APPLIED ===== */
.applied, .Applied, .APPLIED{
    background:#f1f5f9;
    color:#334155;
    border:1px solid #cbd5f5;
}
</style>

</head>
<body>

<?php
session_start();
include("db.php");
include("header.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter'){
    header("Location: login.php");
    exit;
}

$recruiter_id = $_SESSION['user_id'];
?>

<div class="container">
    <h2>Applicants</h2>

    <!-- JOB APPLICANTS -->
    <h3>Job Applicants</h3>
    <?php
    $job_applicants = mysqli_query($conn, "
        SELECT a.*, j.title AS job_title, u.name AS applicant_name, u.email, u.skills
        FROM applications a
        JOIN jobs j ON a.job_id=j.id
        JOIN users u ON a.user_id=u.id
        WHERE j.recruiter_id='$recruiter_id'
        ORDER BY a.applied_at DESC
    ");

    if(mysqli_num_rows($job_applicants) > 0){
    ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Skills</th>
            <th>Job</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while($a = mysqli_fetch_assoc($job_applicants)){ ?>
        <tr>
            <td data-label="Name"><?php echo htmlspecialchars($a['applicant_name']); ?></td>
            
            <td data-label="Email"><?php echo htmlspecialchars($a['email']); ?></td>
            
            <td data-label="Skills">
                <?php
                foreach(explode(',', $a['skills']) as $skill){
                    echo '<span class="skill">'.htmlspecialchars(trim($skill)).'</span>';
                }
                ?>
            </td>
            
            <td data-label="Job"><?php echo htmlspecialchars($a['job_title']); ?></td>
            
            <td data-label="Status">
    <span class="status <?php echo $a['status']; ?>">
        <?php echo ucfirst($a['status']); ?>
    </span>
</td>
            
            <td data-label="Date"><?php echo date('d M Y', strtotime($a['applied_at'])); ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } else { echo "<p>No job applicants yet.</p>"; } ?>

    <!-- INTERNSHIP APPLICANTS -->
    <h3>Internship Applicants</h3>
    <?php
    $intern_applicants = mysqli_query($conn, "
        SELECT a.*, i.title AS intern_title, u.name AS applicant_name, u.email, u.skills
        FROM applications a
        JOIN internships i ON a.internship_id=i.id
        JOIN users u ON a.user_id=u.id
        WHERE i.recruiter_id='$recruiter_id'
        ORDER BY a.applied_at DESC
    ");

    if(mysqli_num_rows($intern_applicants) > 0){
    ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Skills</th>
            <th>Internship</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while($a = mysqli_fetch_assoc($intern_applicants)){ ?>
        <tr>
            <td data-label="Name"><?php echo htmlspecialchars($a['applicant_name']); ?></td>
            
            <td data-label="Email"><?php echo htmlspecialchars($a['email']); ?></td>
            
            <td data-label="Skills">
                <?php
                foreach(explode(',', $a['skills']) as $skill){
                    echo '<span class="skill">'.htmlspecialchars(trim($skill)).'</span>';
                }
                ?>
            </td>
            
            <td data-label="Internship"><?php echo htmlspecialchars($a['intern_title']); ?></td>
            
           <td data-label="Status">
    <span class="status <?php echo $a['status']; ?>">
        <?php echo ucfirst($a['status']); ?>
    </span>
</td>
            
            <td data-label="Date"><?php echo date('d M Y', strtotime($a['applied_at'])); ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } else { echo "<p>No internship applicants yet.</p>"; } ?>

</div>

<?php include("footer.php"); ?>

</body>
</html>