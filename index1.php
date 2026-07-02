<!--index2--!>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HireSmartPro | Find Your Dream Job</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f4f7fb;
            color:#1f2937;
        }

        /* ===== HEADER ===== */
        header{
            background:#0f172a;
            padding:15px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        header h1{
            color:#38bdf8;
            font-size:28px;
        }

        nav a{
            color:white;
            text-decoration:none;
            margin-left:25px;
            font-size:15px;
            transition:0.3s;
        }

        nav a:hover{
            color:#38bdf8;
        }

        /* ===== HERO SECTION ===== */
        .hero{
            display:grid;
            grid-template-columns:1fr 1fr;
            padding:70px 60px;
            background:linear-gradient(to right,#0f172a,#1e293b);
            color:white;
            align-items:center;
        }

        .hero h2{
            font-size:46px;
            margin-bottom:20px;
        }

        .hero p{
            font-size:17px;
            margin-bottom:30px;
            line-height:1.6;
            color:#e5e7eb;
        }

        .hero button{
            background:#38bdf8;
            border:none;
            padding:14px 28px;
            font-size:16px;
            border-radius:6px;
            cursor:pointer;
            font-weight:600;
        }

        .hero button:hover{
            background:#0ea5e9;
        }

        .hero img{
            width:100%;
            border-radius:14px;
            box-shadow:0 15px 40px rgba(0,0,0,0.3);
        }

        /* ===== SECTION TITLE ===== */
        .section-title{
            text-align:center;
            margin:60px 0 30px;
        }

        .section-title h3{
            font-size:30px;
        }

        .section-title p{
            color:#6b7280;
            margin-top:8px;
        }

        /* ===== JOB CATEGORIES ===== */
        .categories{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:25px;
            padding:0 60px;
        }

        .category{
            background:white;
            padding:25px;
            border-radius:12px;
            text-align:center;
            box-shadow:0 8px 25px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .category:hover{
            transform:translateY(-6px);
        }

        .category img{
            width:60px;
            margin-bottom:15px;
        }

        .category h4{
            font-size:18px;
        }

        /* ===== FEATURED JOBS ===== */
        .jobs{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:25px;
            padding:0 60px;
        }

        .job-card{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 8px 25px rgba(0,0,0,0.08);
        }

        .job-card h4{
            color:#0f172a;
            font-size:18px;
        }

        .job-card p{
            font-size:14px;
            color:#6b7280;
            margin:6px 0;
        }

        .job-card span{
            display:inline-block;
            background:#e0f2fe;
            color:#0284c7;
            padding:6px 14px;
            border-radius:20px;
            font-size:13px;
            margin-top:10px;
        }

        /* ===== COMPANIES ===== */
        .companies{
            display:flex;
            justify-content:center;
            gap:40px;
            padding:20px 60px 60px;
            flex-wrap:wrap;
        }

        .companies img{
            width:120px;
            filter:grayscale(100%);
            opacity:0.7;
            transition:0.3s;
        }

        .companies img:hover{
            filter:none;
            opacity:1;
        }

        /* ===== CTA ===== */
        .cta{
            background:#38bdf8;
            padding:60px;
            text-align:center;
            color:#0f172a;
        }

        .cta h3{
            font-size:32px;
            margin-bottom:15px;
        }

        .cta-btn{
    background:#0f172a;
    color:white;
    padding:14px 30px;
    font-size:16px;
    border-radius:6px;
    text-decoration:none;
    display:inline-block;
    font-weight:600;
    transition:0.3s;
}

.cta-btn:hover{
    background:#1e293b;
}


        /* ===== FOOTER ===== */
        footer{
            background:#0f172a;
            color:#9ca3af;
            text-align:center;
            padding:20px;
            font-size:14px;
        }

        /* ===== RESPONSIVE ===== */
        @media(max-width:900px){
            .hero{
                grid-template-columns:1fr;
                text-align:center;
            }
            .hero img{
                margin-top:30px;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>HireSmartPro</h1>
    <nav>
        <a href="index1.php">Home</a>
        <a href="index.php">Jobs</a>
        <a href="index.php">Internship</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<section class="hero">
    <div>
        <h2>Find Your Dream Job<br>With Confidence</h2>
        <p>Search thousands of jobs, internships, and career opportunities from top companies across India.</p>
        <button><a href="index.php" class="btn">Explore Jobs</a>
</button>
    </div>
    <img src="p.jpg" alt="Job Portal">
</section>

<div class="section-title">
    <h3>Popular Job Categories</h3>
    <p>Choose jobs by your skills and interests</p>
</div>

<section class="categories">
    <div class="category">
        <img src="it1.png">
        <h4>IT & Software</h4>
    </div>
    <div class="category">
        <img src="ma.png">
        <h4>Marketing</h4>
    </div>
    <div class="category">
        <img src="f.png">
        <h4>Finance</h4>
    </div>
    <div class="category">
        <img src="de.png">
        <h4>Design</h4>
    </div>
</section>

<div class="section-title">
    <h3>Featured Jobs</h3>
    <p>Latest openings from top companies</p>
</div>

<section class="jobs">
    <div class="job-card">
        <h4>Digital Marketing Executive</h4>
        <p>Infotech Solutions • Delhi</p>
        <p>₹40,000 / Month</p>
        <span>Full Time</span>
    </div>
    <div class="job-card">
        <h4>Web Developer</h4>
        <p>CodeCrafters Pvt. Ltd. • Pune</p>
        <p>₹35,000 / Month</p>
        <span>Internship</span>
    </div>
    <div class="job-card">
        <h4>UI/UX Designer</h4>
        <p>Tech Horizon • Bangalore</p>
        <p>₹50,000 / Month</p>
        <span>Remote</span>
    </div>
</section>

<div class="section-title">
    <h3>Trusted by Companies</h3>
</div>

<section class="companies">
    <img src="l.jpg">
    <img src="micro.png">
    <img src="a.jpg">
    <img src="g1.jpg">
</section>

<section class="cta">
    <h3>Ready to Start Your Career?</h3>
    <p>Join thousands of job seekers today</p><br>
    <a href="index.php" class="cta-btn">Get Started</a>

</section>

<footer>
    © 2026 HireSmartPro | All Rights Reserved
</footer>

</body>
</html>
