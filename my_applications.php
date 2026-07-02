
<?php
session_start();
include("db.php");
include("header.php");

/* Only jobseeker access */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'jobseeker') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch applications */
$sql = "
SELECT 
    COALESCE(a.status, 'applied') AS status,
    a.applied_at,
    a.job_id,
    j.title AS job_title,
    i.title AS internship_title
FROM applications a
LEFT JOIN jobs j ON a.job_id = j.id
LEFT JOIN internships i ON a.internship_id = i.id
WHERE a.user_id = '$user_id'
ORDER BY a.applied_at DESC
";

$result = mysqli_query($conn, $sql);
?>

<div class="container">
    <h2>My Applications</h2>

    <table class="app-table">
        <tr>
            <th>Type</th>
            <th>Job / Internship</th>
            <th>Status</th>
            <th>Applied On</th>
        </tr>

        <?php if(mysqli_num_rows($result) > 0){ ?>
            <?php while($app = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?= $app['job_id'] ? 'Job' : 'Internship'; ?></td>

                <td>
                    <?= $app['job_id']
                        ? htmlspecialchars($app['job_title'])
                        : htmlspecialchars($app['internship_title']); ?>
                </td>

                <td>
                    <?php
                        // FIX: normalize status
                        $status = strtolower(trim($app['status']));
                        if($status === 'approved'){ ?>
                            <span class="status approved">Approved</span>
                        <?php } elseif($status === 'rejected'){ ?>
                            <span class="status rejected">Rejected</span>
                        <?php } else { ?>
                            <span class="status applied">Applied</span>
                        <?php } ?>
                </td>

                <td><?= date("d M Y", strtotime($app['applied_at'])); ?></td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="4" style="text-align:center;">No applications found</td>
            </tr>
        <?php } ?>
    </table>
</div>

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
    background: linear-gradient(135deg, #dbeafe, #f0f9ff);
    min-height: 100vh;
}

/* CONTAINER */
.container{
    max-width: 1000px;
    margin: 50px auto;
    padding: 20px;
}

/* HEADING */
.container h2{
    font-size:28px;
    font-weight:600;
    color:#0f172a;
    margin-bottom:25px;
    text-align:left; /* Heading left-aligned */
}

/* TABLE */
.app-table{
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 12px; /* space between rows for card effect */
}

/* HEADER ROW */
.app-table th{
    text-align:left;
    padding: 12px 15px;
    background: #0f172a;
    color: #fff;
    border-radius: 8px 8px 0 0;
}

/* TABLE CELLS */
.app-table td{
    padding: 12px 15px;
    background:#fff;
    border-left:1px solid #e5e7eb;
    border-right:1px solid #e5e7eb;
}

/* ROWS */
.app-table tr{
    transition: transform 0.2s, box-shadow 0.2s;
}

/* ROW HOVER */
.app-table tr:hover td{
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}

/* STATUS BADGES */
.status{
    padding:5px 12px;
    border-radius:12px;
    font-weight:600;
    font-size:13px;
    display:inline-block;
    min-width:70px;
    text-align:center;
}

.status.applied{
    background: #e0f2fe;
    color: #0369a1;
}

.status.approved{
    background: #dcfce7;
    color: #166534;
}

.status.rejected{
    background: #fee2e2;
    color: #991b1b;
}

/* EMPTY ROW */
.app-table td[colspan]{
    text-align:center;
    color:#64748b;
    font-style:italic;
}

/* RESPONSIVE TABLE */
@media(max-width:768px){
    .app-table th, .app-table td{
        padding:10px;
        font-size:14px;
    }
}
</style>
<?php include("footer.php"); ?>
