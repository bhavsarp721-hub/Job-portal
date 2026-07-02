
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
    background: linear-gradient(135deg,#e0f2fe,#f1f5f9);
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:50px auto;
    padding:0 20px;
}

/* HEADING */
.container h2{
    text-align:center;
    font-size:30px;
    font-weight:600;
    color:#0f172a;
    margin-bottom:30px;
}

/* ================= SEARCH BOX ================= */
form{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    padding:20px;
    border-radius:16px;
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(12px);
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    margin-bottom:35px;
}

/* INPUTS */
form input,
form select{
    flex:1;
    min-width:200px;
    padding:12px 14px;
    border-radius:10px;
    border:1px solid #cbd5f5;
    background:#f8fafc;
    font-size:14px;
    transition:0.3s;
}

form input:focus,
form select:focus{
    border-color:#38bdf8;
    box-shadow:0 0 0 3px rgba(56,189,248,0.2);
    outline:none;
    background:#fff;
}

/* SEARCH BUTTON */
form button{
    padding:12px 20px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#38bdf8,#2563eb);
    color:#000;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

form button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(37,99,235,0.3);
}

/* ================= CARDS ================= */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

/* CARD */
.card{
    position:relative;
    background:#ffffff;
    padding:16px;
    border-radius:16px;
    border:1px solid #e2e8f0;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
    transition:0.3s;
    overflow:hidden;

    display: flex;
    flex-direction: column;
    align-items: center; /* centers children horizontally */
}


/* TOP GRADIENT STRIP */
.card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:5px;
    background:linear-gradient(135deg,#38bdf8,#2563eb);
}

/* HOVER */
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

/* TITLE */
.card h3{
    font-size:18px;
    margin-bottom:10px;
    color:#0f172a;
}

/* TEXT */
.card p{
    font-size:13px;
    margin-bottom:6px;
    color:#475569;
}

/* BADGES */
.badge{
    display:inline-block;
    margin-left:6px;
    padding:3px 8px;
    border-radius:10px;
    font-size:11px;
    font-weight:600;
}

.badge.paid{
    background:#dcfce7;
    color:#166534;
}

.badge.unpaid{
    background:#fee2e2;
    color:#991b1b;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:15px;
    padding:8px 16px;
    background:linear-gradient(135deg,#38bdf8,#2563eb);
    color:#000;
    text-decoration:none;
    border-radius:8px;
    font-size:13px;
    font-weight:600;
    text-align:center;
    align-self:center;   /* ⭐ THIS IS MAIN FIX */
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(37,99,235,0.35);
}/* NO RESULT */
.cards p{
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
$type = isset($_GET['type']) ? $_GET['type'] : '';

$sql = "SELECT i.*, u.company_name FROM internships i JOIN users u ON i.recruiter_id = u.id WHERE 1";

if($keyword) $sql .= " AND i.title LIKE '%$keyword%'";
if($location) $sql .= " AND i.location LIKE '%$location%'";
if($type) $sql .= " AND i.type='$type'";

$result = mysqli_query($conn, $sql);
?>

<div class="container">
    <h2>Search Internships</h2>
    <form method="get">
        <input type="text" name="keyword" placeholder="Internship title" value="<?php echo htmlspecialchars($keyword); ?>">
        <input type="text" name="location" placeholder="Location" value="<?php echo htmlspecialchars($location); ?>">
        <select name="type">
            <option value="">Select Type</option>
            <option value="paid" <?php if($type=='paid') echo 'selected'; ?>>Paid</option>
            <option value="unpaid" <?php if($type=='unpaid') echo 'selected'; ?>>Unpaid</option>
        </select>
        <button type="submit">Search</button>
    </form>

    <div class="cards">
<?php if(mysqli_num_rows($result) > 0) { ?>
    <?php while($intern = mysqli_fetch_assoc($result)) { ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($intern['title']); ?></h3>
            <p><strong>Company:</strong> <?php echo htmlspecialchars($intern['company_name']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($intern['location']); ?></p>
            <p><strong>Duration:</strong> <?php echo $intern['duration_months']; ?> months</p>
            <p><strong>Stipend:</strong> 
                <?php echo $intern['type']=='paid' ? '₹'.number_format($intern['stipend']) : 'Unpaid'; ?>
            </p>
            <a href="internship_details.php?id=<?php echo $intern['id']; ?>" class="btn">
                View Details
            </a>
        </div>
    <?php } ?>
<?php } else { ?>
    <p>No internships found.</p>
<?php } ?>
</div>
</div>
