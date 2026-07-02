<!DOCTYPE html>
<html>
<head>
    <title>Contact Us | JobPortal</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg, #eef2ff, #e0f2fe);
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 60px;
    background:#ffffff;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

.header h1{
    color:#2563eb;
}

.header nav a{
    margin-left:20px;
    text-decoration:none;
    color:#334155;
    font-size:14px;
}

.header nav a.active,
.header nav a:hover{
    color:#2563eb;
}

/* HERO */
.contact-hero{
    text-align:center;
    padding:70px 20px;
    background: linear-gradient(135deg, #2563eb, #60a5fa);
    color:#ffffff;
}

.contact-hero h2{
    font-size:32px;
    margin-bottom:10px;
}

.contact-hero p{
    font-size:15px;
}

/* CONTACT SECTION */
.contact-container{
    display:flex;
    justify-content:center;
    gap:30px;
    padding:60px;
    flex-wrap:wrap;
}

/* CONTACT CARDS */
.contact-card{
    width:300px;
    background:#ffffff;
    padding:30px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
}

.contact-card:hover{
    transform:translateY(-8px);
}

/* ICON */
.contact-card .icon{
    font-size:30px;
    margin-bottom:15px;
}

/* TEXT */
.contact-card h3{
    margin-bottom:10px;
    color:#1e293b;
}

.contact-card p{
    font-size:14px;
    color:#64748b;
}

/* EXTRA INFO BOX */
.info-box{
    width:100%;
    max-width:800px;
    margin:auto;
    background:#ffffff;
    padding:25px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.info-box p{
    margin:5px 0;
    color:#475569;
}

/* FOOTER */
.footer{
    text-align:center;
    padding:20px;
    background:#1e293b;
    color:#ffffff;
    margin-top:40px;
}
</style>

</head>
<body>

<!-- Header -->
<header class="header">
    <h1>JobPortal</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php" class="active">Contact</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<!-- Hero -->
<section class="contact-hero">
    <h2>Contact Us</h2>
    <p>Reach out to us for any support, job queries, or recruitment assistance.</p>
</section>

<!-- Contact Cards -->
<section class="contact-container">

    <div class="contact-card">
        <div class="icon">📧</div>
        <h3>Email</h3>
        <p>support@jobportal.com</p>
    </div>

    <div class="contact-card">
        <div class="icon">📞</div>
        <h3>Phone</h3>
        <p>+91 1234567895</p>
    </div>

    
</section>

<!-- Extra Info -->
<div class="info-box">
    <p>✔ Fast Response</p>
    <p>✔ 24/7 Support</p>
    <p>✔ Trusted Smart Recruitment Platform</p>
</div>

<!-- Footer -->
<footer class="footer">
    <p>© 2026 JobPortal | Smart Recruiter System</p>
</footer>

</body>
</html>