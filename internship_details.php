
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
    background:linear-gradient(135deg,#faf5ff,#fdf4ff); /* soft purple */
}

/* MAIN CONTAINER CENTER */
.container{
    max-width:700px;
    margin:60px auto;
    background:#ffffff;
    padding:35px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    position:relative;
}

/* TOP BORDER DESIGN */
.container::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:6px;
    background:linear-gradient(90deg,#c084fc,#a855f7);
    border-radius:18px 18px 0 0;
}

/* TITLE */
.container h2{
    font-size:26px;
    color:#1e293b;
    margin-bottom:20px;
}

/* TEXT */
.container p{
    font-size:15px;
    color:#475569;
    margin-bottom:12px;
    line-height:1.7;
}

/* LABELS */
.container p strong{
    color:#0f172a;
}

/* DESCRIPTION BOX */
.container p:last-of-type{
    background:#faf5ff;
    padding:18px;
    border-radius:12px;
    border-left:5px solid #a855f7;
    margin-top:15px;
}

/* BADGES */
.badge{
    display:inline-block;
    margin-left:8px;
    padding:5px 12px;
    font-size:12px;
    border-radius:20px;
    font-weight:500;
}

/* PAID */
.paid{
    background:#dcfce7;
    color:#166534;
}

/* UNPAID */
.unpaid{
    background:#fee2e2;
    color:#991b1b;
}

/* UNIQUE PURPLE BUTTON (NO CONFLICT) */
.apply-btn{
    display:inline-block;
    margin-top:25px;
    padding:12px 28px;
    background:linear-gradient(135deg,#581c87,#7c3aed);
    color:#fffffff;
    border:none;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
letter-spacing:0.5px;
    text-transform:uppercase;
    transition:all 0.3s ease;
}

/* HOVER */
.apply-btn:hover{
    background:#e9d5ff;  /* light purple */
    color:#000;          /* black text visible */
    transform:translateY(-2px);
}
/* LOGIN LINK */
.container a{
    color:#9333ea;
    text-decoration:none;
    font-weight:500;
}

.container a:hover{
    text-decoration:underline;
}

/* RESPONSIVE */
@media(max-width:600px){
    .container{
        margin:30px 15px;
        padding:25px;
    }

    .container h2{
        font-size:22px;
    }
}</style><?php
session_start();
include("db.php");
include("header.php");

if(!isset($_GET['id'])){
    echo "<p>Invalid Internship.</p>";
    include("footer.php");
    exit;
}

$intern_id = intval($_GET['id']);

// Fetch internship details
$sql = "SELECT i.*, u.company_name FROM internships i JOIN users u ON i.recruiter_id = u.id WHERE i.id='$intern_id'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)==0){
    echo "<p>Internship not found.</p>";
    include("footer.php");
    exit;
}

$intern = mysqli_fetch_assoc($result);
?>

<div class="container">
    <h2><?php echo htmlspecialchars($intern['title']); ?></h2>
    <p><strong>Company:</strong> <?php echo htmlspecialchars($intern['company_name']); ?></p>
    <p><strong>Location:</strong> <?php echo htmlspecialchars($intern['location']); ?></p>
    <p><strong>Duration:</strong> <?php echo $intern['duration_months']; ?> months</p>
   <p>
<strong>Stipend:</strong> 
<?php if($intern['type']=='paid'){ ?>
    ₹<?php echo number_format($intern['stipend']); ?>
    <span class="badge paid">Paid</span>
<?php } else { ?>
    Unpaid
    <span class="badge unpaid">Unpaid</span>
<?php } ?>
</p>
    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($intern['description'])); ?></p>

    <?php if(isset($_SESSION['user_id']) && $_SESSION['role']=='jobseeker'){ ?>
    <a href="apply.php?internship_id=<?php echo $intern['id']; ?>" class="apply-btn">
        Apply Now →
    </a>
<?php } else { ?>
    <p><a href="login.php">Login as Jobseeker to Apply</a></p>
<?php } ?>
</div>
