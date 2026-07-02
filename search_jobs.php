
<style>@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* BODY */
body{
    background: linear-gradient(135deg,#e0f2fe,#f8fafc);
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:50px auto;
    padding:0 20px;
}

/* HEADING */
.container h2{
    font-size:30px;
    text-align:center;
    margin-bottom:30px;
    color:#0f172a;
    font-weight:600;
}

/* ================= SEARCH BAR (GLASS STYLE) ================= */
form{
    display:flex;
    gap:12px;
    margin-bottom:40px;
    flex-wrap:wrap;
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(12px);
    padding:15px;
    border-radius:14px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

/* INPUT */
form input{
    flex:1;
    min-width:200px;
    padding:12px 14px;
    border-radius:10px;
    border:1px solid #d1d5db;
    font-size:14px;
    background:#fff;
    transition:0.3s;
}

form input:focus{
    border-color:#0ea5e9;
    box-shadow:0 0 0 3px rgba(14,165,233,0.2);
    outline:none;
}

/* SEARCH BUTTON */
form button{
    padding:12px 24px;
    background:linear-gradient(135deg,#38bdf8,#2563eb);
    color:#000;
    border:none;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

form button:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(37,99,235,0.3);
}

/* ================= CARD GRID ================= */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:25px;
}

/* ================= JOB CARD ================= */
.card{
    background:#ffffff;
    padding:22px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    border:1px solid #e5e7eb;
    position:relative;
    overflow:hidden;
    transition:0.3s;
}

/* TOP COLOR STRIP */
.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:5px;
    background:linear-gradient(90deg,#38bdf8,#2563eb);
}

/* HOVER EFFECT */
.card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
}

/* TITLE */
.card h3{
    font-size:20px;
    margin-bottom:10px;
    color:#0f172a;
}

/* TEXT */
.card p{
    font-size:14px;
    color:#475569;
    margin-bottom:6px;
}

/* LABEL */
.card strong{
    color:#111827;
}

/* ================= BUTTON ================= */
.btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 18px;
    border-radius:8px;
    background:linear-gradient(135deg,#38bdf8,#2563eb);
    color:#000;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(37,99,235,0.3);
}

/* EMPTY MESSAGE */
.no-data{
    grid-column:1/-1;
    text-align:center;
    font-size:16px;
    color:#64748b;
}

/* RESPONSIVE */
@media(max-width:768px){
    form{
        flex-direction:column;
    }

    form button{
        width:100%;
    }
}
</style>
<?php
session_start();
include("db.php");
include("header.php");

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
$location = isset($_GET['location']) ? mysqli_real_escape_string($conn, $_GET['location']) : '';

$sql = "SELECT j.*, u.company_name FROM jobs j JOIN users u ON j.recruiter_id = u.id WHERE 1";

if($keyword) $sql .= " AND j.title LIKE '%$keyword%'";
if($location) $sql .= " AND j.location LIKE '%$location%'";

$result = mysqli_query($conn, $sql);
?>

<div class="container">
    <h2>Search Jobs</h2>
    <form method="get">
        <input type="text" name="keyword" placeholder="Job title" value="<?php echo htmlspecialchars($keyword); ?>">
        <input type="text" name="location" placeholder="Location" value="<?php echo htmlspecialchars($location); ?>">
        <button type="submit">Search</button>
    </form>

   <div class="cards">
    <?php if(mysqli_num_rows($result) > 0) { ?>
        <?php while($job = mysqli_fetch_assoc($result)) { ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                <p><strong>Salary:</strong> ₹<?php echo number_format($job['salary']); ?> / <?php echo $job['package_type']; ?></p>
                <a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn">View Details</a>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p style="grid-column: 1/-1; text-align:center; color:#6b7280; font-size:16px;">
            No jobs found matching your search.
        </p>
    <?php } ?>
</div>
</div>
