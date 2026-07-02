
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HireSmartPro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="nav-container">
            <div class="logo">
                <a href="index.php"><img src="logo.png" alt="HireSmartPro" height="80"></a>
            </div>
            <nav>
                <ul>
                    <li><a href="index1.php">Home</a></li>
		      <li><a href="search_jobs.php">Search Job</a></li>
	    		<li><a href="search_internships.php">Search Internship</a></li>
			<li><a href="community_post.php">Community Post</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($_SESSION['role']=='jobseeker'): ?>
                            <li><a href="jobseeker_dashboard.php">Dashboard</a></li>
                            <li><a href="jobseeker_profile.php">Profile</a></li>
                        <?php elseif($_SESSION['role']=='recruiter'): ?>
                            <li><a href="recruiter_dashboard.php">Dashboard</a></li>
                            <li><a href="recruiter_company-profile.php">Company Profile</a></li>
                        <?php elseif($_SESSION['role']=='admin'): ?>
                            <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>

    
   


                </ul>
            </nav>
        </div>
    </header>

    <style>
        /* ================= HEADER MAIN ================= */
/* ================= UNIQUE PREMIUM HEADER ================= */
header {
    position: sticky;
    top: 0;
    z-index: 1000;
    backdrop-filter: blur(12px);
    background: rgba(15, 23, 42, 0.85);
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* NAV CONTAINER */
.nav-container {
    width: 92%;
    max-width: 1300px;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 0;
}

/* LOGO */
.logo img {
    height: 55px;
    transition: 0.4s ease;
}

.logo img:hover {
    transform: rotate(-3deg) scale(1.08);
}

/* NAVIGATION */
nav ul {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 18px;
    margin: 0;
    padding: 0;
}

/* NAV LINKS */
nav ul li a {
    text-decoration: none;
    color: #e2e8f0;
    font-size: 14px;
    font-weight: 500;
    padding: 8px 16px;
    border-radius: 30px;
    transition: all 0.3s ease;
    position: relative;
}

/* Glow Hover Effect */
nav ul li a:hover {
    background: rgba(99,102,241,0.15);
    color: #6366f1;
    box-shadow: 0 0 12px rgba(99,102,241,0.4);
}

/* Animated Bottom Line */
nav ul li a::after {
    content: "";
    position: absolute;
    left: 50%;
    bottom: 0;
    transform: translateX(-50%);
    width: 0%;
    height: 2px;
    background: #6366f1;
    transition: 0.3s ease;
}

nav ul li a:hover::after {
    width: 60%;
}

/* Login Button */
nav ul li a[href="login.php"] {
    border: 1px solid #6366f1;
    color: #6366f1;
}

nav ul li a[href="login.php"]:hover {
    background: #6366f1;
    color: white;
}

/* Register Button */
nav ul li a[href="register.php"] {
    background: #6366f1;
    color: white;
}

nav ul li a[href="register.php"]:hover {
    background: #4f46e5;
}

/* Logout */
nav ul li a[href="logout.php"] {
    background: #ef4444;
    color: white;
}

nav ul li a[href="logout.php"]:hover {
    background: #dc2626;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    nav ul {
        flex-wrap: wrap;
        gap: 10px;
    }

    nav ul li a {
        font-size: 13px;
        padding: 6px 12px;
    }
}    </style>
