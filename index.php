<!--index1--!>
<?php
include("db.php");
include("header.php");
?>
<style>
/* ================= RESET ================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

body {
    background: #f4f6f8;
    color: #1f2937;
}

/* ================= MAIN CONTAINER ================= */
.container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

/* ================= SECTION HEADINGS ================= */
.container h2 {
    font-size: 26px;
    font-weight: 700;
    color: #0a66c2;
    margin: 40px 0 20px;
    position: relative;
    padding-left: 20px;
}

.container h2::before {
    content: "";
    position: absolute;
    left: 0;
    top: 6px;
    width: 6px;
    height: 80%;
    background: #0a66c2;
    border-radius: 5px;
}

/* ================= CARD GRID ================= */

    .cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    justify-content: center; /* center cards if extra space */
}



/* ================= CARD ================= */
.card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    max-width: 320px;  /* new: prevent card from being too wide */
    width: 100%;       /* take full width inside grid column */
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

/* ================= CARD TITLE ================= */
.card h3 {
    font-size: 20px;
    color: #0a66c2;
    margin-bottom: 10px;
    line-height: 1.3;
}

/* ================= CARD TEXT ================= */
.card p {
    font-size: 14.5px;
    margin-bottom: 8px;
    color: #374151;
    line-height: 1.5;
}

.card p strong {
    color: #111827;
}

/* ================= SALARY / BADGE ================= */
.card .salary-badge {
    display: block;
    background: #e0f2fe;
    color: #0369a1;
    font-size: 13px;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 25px;
    margin: 12px auto;
    text-align: center;
}

/* ================= BUTTON ================= */
.btn {
    display: block;  /* full width inside card */
    text-align: center;
    padding: 10px 0; 
    background: linear-gradient(135deg, #0a66c2, #004182);
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
    margin-top: 12px;
}

.btn:hover {
    background: linear-gradient(135deg, #004182, #002c5f);
    transform: translateY(-2px);
}

/* Space between section text and cards */
.section-info {
    margin-bottom: 25px;   /* increase if you want more space */
    color: #4b5563;
    font-size: 20px;
}
/* ================= POST CARD ================= */
.post-card {
    border-left: 5px solid #0a66c2;
    background: #ffffff;
    padding: 20px;
}

.post-card p {
    font-size: 15px;
    color: #1f2937;
    margin-bottom: 5px;
}

.post-card small {
    display: block;
    margin-top: 8px;
    color: #6b7280;
    font-size: 12px;
}

/* ================= EMPTY DATA ================= */
.no-data {
    text-align: center;
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    color: #6b7280;
    font-size: 16px;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .container h2 {
        font-size: 22px;
    }

    .cards {
        gap: 20px;
    }
}

@media (max-width: 480px) {
    .card {
        padding: 18px;
    }

    .btn {
        padding: 10px 16px;
        font-size: 13px;
    }

    .salary-badge {
        font-size: 12px;
        padding: 5px 10px;
    }
}

</style>
<?php
// Fetch featured jobs (latest 5)
$jobs_sql = "SELECT j.*, u.company_name FROM jobs j JOIN users u ON j.recruiter_id = u.id ORDER BY j.created_at DESC LIMIT 5 ";
$jobs_result = mysqli_query($conn, $jobs_sql);

// Fetch featured internships (latest 5)
$internships_sql = "SELECT i.*, u.company_name FROM internships i JOIN users u ON i.recruiter_id = u.id ORDER BY i.created_at DESC LIMIT 5";
$internships_result = mysqli_query($conn, $internships_sql);

// Fetch posts feed (latest 5)
$posts_sql = "SELECT p.*, u.name FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC LIMIT 5";
$posts_result = mysqli_query($conn, $posts_sql);
?>
<div class="container">
    <h2>Latest Job Openings</h2>
    <p class="section-info">Discover newly posted jobs from verified companies</p>
    <div class="cards">
        <?php while($job = mysqli_fetch_assoc($jobs_result)) { ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                
<p><strong>Experience Required:</strong> <?php echo htmlspecialchars($job['experience_required']); ?></p>
    
<p class="salary-badge">
₹<?php echo number_format($job['salary']); ?> / <?php echo $job['package_type']; ?>
</p>

                <a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn">View Details</a>
            </div>
        <?php } ?>
    </div>

<h2>Latest Internships</h2>
    <p class="section-info">Start your career with hands-on internship opportunities</p>
    <div class="cards">
        <?php while($intern = mysqli_fetch_assoc($internships_result)) { ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($intern['title']); ?></h3>
                <p><strong>Company:</strong> <?php echo htmlspecialchars($intern['company_name']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($intern['location']); ?></p>
                <p><strong>Duration:</strong> <?php echo $intern['duration_months']; ?> months</p>
                <p><strong>Stipend:</strong> <?php echo $intern['type']=='paid' ? '₹'.number_format($intern['stipend']) : 'Unpaid'; ?></p>
                <a href="internship_details.php?id=<?php echo $intern['id']; ?>" class="btn">View Details</a>
            </div>
        <?php } ?>
    </div>

   <h2>Community Posts</h2> <p class="section-info">Career tips, hiring updates & student experiences</p>
    <div class="cards">
        <?php while($post = mysqli_fetch_assoc($posts_result)) { ?>
            <div class="card post-card">
                <p><strong><?php echo htmlspecialchars($post['name']); ?>:</strong> <?php echo htmlspecialchars($post['content']); ?></p>
                <small><?php echo date('d M Y', strtotime($post['created_at'])); ?></small>
            </div>
        <?php } ?>
    </div>
</div>

<?php include("footer.php"); ?>
