<footer>
    <div class="footer-container">
        <p>&copy; <?php echo date('Y'); ?> HireSmartPro. All Rights Reserved.</p>
        <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>
</footer>

<style>
/* FOOTER BASE */
footer {
    background: linear-gradient(135deg, #2563eb, #38bdf8);
    color: #fff;
    padding: 25px 0;
    margin-top: auto; /* ensures footer stays at bottom */
    font-family: 'Poppins', sans-serif;
}

/* CONTAINER */
.footer-container {
    max-width: 1200px;
    width: 90%;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

/* COPYRIGHT TEXT */
.footer-container p {
    font-size: 14px;
    color: #f0f9ff;
    margin: 0;
}

/* LINKS */
.footer-links {
    list-style: none;
    display: flex;
    gap: 20px;
    padding: 0;
    margin: 0;
}

.footer-links li a {
    color: #ffffffcc;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
}

/* HOVER EFFECT */
.footer-links li a::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: -3px;
    width: 0%;
    height: 2px;
    background: #fff;
    transition: width 0.3s ease;
}

.footer-links li a:hover {
    color: #fff;
}

.footer-links li a:hover::after {
    width: 100%;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .footer-container {
        flex-direction: column;
        text-align: center;
    }

    .footer-links {
        justify-content: center;
        gap: 15px;
        margin-top: 10px;
    }
}
</style>