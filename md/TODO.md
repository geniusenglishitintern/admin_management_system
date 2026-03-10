- [x] Fix add_leave.php insert statement to use correct column names (start_date, end_date) and remove 'address' from insert
- [x] Update admin_leave.php to query 'leave_details' table joined with 'employee' table for employee names
- [x] Update admin_leave.php to use correct column names (leave_id, start_date, end_date)
- [x] Update admin_leave.php status updates to use 'approved'/'rejected' instead of 'Approved'/'Rejected'
- [ ] Test the connection by applying a leave and checking admin page











<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Genius English Academy</title>
<link rel="shortcut icon" href="assets/must.png">
<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body */
body {
    font-family: 'Segoe UI', sans-serif;
    line-height: 1.6;
    color: #333;
}

/* Header */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 50px;
    background: rgba(0,0,0,0.7);
    position: fixed;
    width: 100%;
    z-index: 100;
}

header .logo {
    font-size: 22px;
    font-weight: bold;
    color: #D4AF37;
}

header nav a {
    color: #fff;
    text-decoration: none;
    margin-left: 25px;
    font-weight: 600;
}

header nav a:hover {
    color: #D4AF37;
}

/* Hero Section */
.hero {
    background: url('uploads/bar.jpg') center/cover no-repeat;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: #fff;
    padding: 0 20px;
}

.hero h1 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 20px;
}

.hero p {
    font-size: 20px;
    margin-bottom: 30px;
}

.hero .btn {
    padding: 12px 30px;
    background: #D4AF37;
    color: #000;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-size: 16px;
    transition: 0.3s;
}

.hero .btn:hover {
    background: #fff;
    color: #000;
}

/* About Section */
.about {
    padding: 80px 50px;
    background: #f5f5f5;
    text-align: center;
}

.about h2 {
    font-size: 36px;
    color: #000;
    margin-bottom: 20px;
}

.about p {
    font-size: 18px;
    max-width: 700px;
    margin: 0 auto;
}

/* Footer */
footer {
    background: #000;
    color: #D4AF37;
    text-align: center;
    padding: 20px;
    font-size: 14px;
}

footer a {
    color: #D4AF37;
    text-decoration: none;
}

footer a:hover {
    text-decoration: underline;
}
</style>

</head>
<body>

<header>
    <div class="logo">Genius English Academy</div>
    <nav>
        <a href="#about">About Us</a>
        <a href="#contact">Contact</a>
        <a href="employee_login.php">Employee Login</a>
    </nav>
</header>

<section class="hero">
    <h1>Welcome to Genius English Academy</h1>
    <p>Empowering students with world-class English education and personalized learning experiences.</p>
    <a href="#about" class="btn">Learn More</a>
</section>

<section id="about" class="about">
    <h2>About Us</h2>
    <p>At Genius English Academy, we provide top-notch English education programs tailored to help learners achieve fluency and confidence. Our experienced educators focus on innovative teaching methods and personalized guidance to ensure every student excels.</p>
</section>

<footer id="contact">
    <p>© 2026 Genius English Academy | <a href="mailto:info@geniusenglish.com">info@geniusenglish.com</a> | Phone: +123 456 7890</p>
</footer>

</body>
</html>
