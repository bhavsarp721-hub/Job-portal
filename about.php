<!DOCTYPE html>
<html>
<head>
    <title>About Us | JobPortal</title>
    <link rel="stylesheet" href="about.css">
<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg, #f1f5f9, #e0f2fe);
}
body{
    background: 
        linear-gradient(rgba(241,245,249,0.9), rgba(224,242,254,0.9)),
        url('img.jpg');
        
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed; /* nice scrolling effect */
}
.hero{
    text-align:center;
    padding:90px 20px;
    color:#ffffff;

    background: 
        linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('images/hero.jpg');

    background-size: cover;
    background-position: center;

    clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
}
/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 70px;
    background:rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
    position:sticky;
    top:0;
    z-index:100;
}

.header h1{
    font-size:24px;
    font-weight:600;
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    -webkit-background-clip:text;
    color:transparent;
}

.header nav a{
    margin-left:25px;
    text-decoration:none;
    color:#334155;
    font-size:14px;
    position:relative;
    transition:0.3s;
}

.header nav a::after{
    content:"";
    position:absolute;
    width:0%;
    height:2px;
    left:0;
    bottom:-5px;
    background:#2563eb;
    transition:0.3s;
}

.header nav a:hover::after,
.header nav a.active::after{
    width:100%;
}

/* HERO */
.hero{
    text-align:center;
    padding:90px 20px;
    background: linear-gradient(135deg, #3b82f6, #60a5fa);
    color:#ffffff;
    clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
}

.hero h2{
    font-size:34px;
    margin-bottom:15px;
    font-weight:600;
}

.hero p{
    font-size:16px;
    max-width:650px;
    margin:auto;
    opacity:0.95;
}

/* ABOUT CARDS */
.about-container{
    display:flex;
    justify-content:center;
    gap:30px;
    padding:80px 60px;
    flex-wrap:wrap;
}

.about-card{
    width:300px;
    padding:30px;
    border-radius:15px;
    background:rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    transition:all 0.3s ease;
    position:relative;
    overflow:hidden;
}

.about-card::before{
    content:"";
    position:absolute;
    width:100%;
    height:4px;
    top:0;
    left:0;
    background: linear-gradient(135deg, #2563eb, #60a5fa);
}

.about-card:hover{
    transform:translateY(-10px) scale(1.02);
}

.about-card h3{
    margin-bottom:15px;
    color:#1e293b;
}

.about-card p{
    font-size:14px;
    color:#64748b;
    line-height:1.7;
}

.about-card ul{
    padding-left:18px;
    color:#64748b;
    font-size:14px;
}

.about-card ul li{
    margin-bottom:8px;
}

/* EXTRA SECTION */
.extra-section{
    display:flex;
    justify-content:center;
    gap:30px;
    padding:60px;
    flex-wrap:wrap;
margin-top: -40px; 
}

.extra-box{
    width:420px;
    padding:35px;
    border-radius:15px;
    background: linear-gradient(135deg, #ffffff, #f1f5f9);
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    transition:0.3s;
    position:relative;
}

.extra-box:hover{
    transform:translateY(-10px);
}

.extra-box h2{
    font-size:20px;
    margin-bottom:15px;
    color:#2563eb;
}

.extra-box p{
    font-size:14px;
    color:#475569;
    line-height:1.7;
}

/* FOOTER */
.footer{
    text-align:center;
    padding:25px;
    background:#1e293b;
    color:#ffffff;
    margin-top:50px;
    font-size:14px;
}

/* RESPONSIVE */
@media(max-width:900px){
    .header{
        flex-direction:column;
        gap:10px;
    }

    .about-container,
    .extra-section{
        padding:40px 20px;
    }

    .hero h2{
        font-size:26px;
    }
}</style>
</head>
<body>

<!-- Header -->
<header class="header">
    <h1>JobPortal</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php" class="active">About</a>
        <a href="contact.php">Contact</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero">
    <h2>About Our Smart Recruitment System</h2>
    <p>Connecting job seekers with the right opportunities and helping recruiters find the best talent efficiently.</p>
</section>

<!-- About Content -->
<section class="about-container">

    <div class="about-card">
        <h3>🎯 Our Mission</h3>
        <p>
            Our mission is to simplify the hiring process by providing a smart platform where recruiters and job seekers can connect easily, securely, and efficiently.
        </p>
    </div>

    <div class="about-card">
        <h3>🚀 What We Offer</h3>
        <ul>
            <li>Easy job search and application</li>
            <li>Smart recruiter dashboard</li>
            <li>Secure user authentication</li>
            <li>Fast hiring process</li>
        </ul>
    </div>

    <div class="about-card">
        <h3>💡 Why Choose Us?</h3>
        <p>
            We provide a modern and user-friendly interface with advanced features that help both job seekers and recruiters save time and make better decisions.
        </p>
    </div>

</section>
<!-- Internship & Recruiters Section -->
<section class="extra-section">

    <div class="extra-box">
        <h2>🎓 Internship Opportunities</h2>
        <p>
            Our platform helps students and freshers find the best internship opportunities to gain real-world experience, improve skills, and kickstart their careers in top companies.
        </p>
    </div>

    <div class="extra-box">
        <h2>🏢 For Recruiters</h2>
        <p>
            Recruiters can easily post jobs and internships, manage applications, and find the most suitable candidates through our smart and efficient recruitment system.
        </p>
    </div>

</section>

<!-- Footer -->
<footer class="footer">
    <p>© 2026 JobPortal | Smart Recruiter System</p>
</footer>

</body>
</html>