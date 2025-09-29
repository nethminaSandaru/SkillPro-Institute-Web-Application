<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contactus</title>
    <link rel="stylesheet" href="../css/Contactus.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
   <!-- Starting Header Section in Contactus Page -->
   <header>
        <a href="welcome.php" class="logo">SkillPro <span><i>Institute</i></span></a>
        <nav>
            <ul class="navbar">
                <li><a href="welcome.php"><strong>Home</strong></a></li>
                <li><a href="Aboutus.php"><strong>About Us</strong></a></li>
                <li><a href="Contactus.php"><strong>Contact Us</strong></a></li>
                <li class="dropdown">
                    <a href="#"><strong>Sign Up</strong><i class='bx bx-chevron-down'></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="studentregister.php">Student Sign Up</a></li>
                        <li><a href="instructorregister.php">Staff Sign Up</a></li>
                        
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#"><strong>Sign In</strong><i class='bx bx-chevron-down'></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="studentlogin.php">Student Sign In</a></li>
                        <li><a href="InstractorLogin.php">Staff Sign In</a></li>
                        <li><a href="AdminSignIn.php">Admin Sign In</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </header>
   <!--Closing Header Section In Contactus Page -->

   <!--Starting Main Class HTML Part -->
    <main>
        <div class="welcome-container">
            <h1><strong>Welcome to SkillPro Institute</strong></h1>
            <p><strong>Empowering futures through quality vocational training.</strong></p>
            <div class="contact-info">
                <strong><p><i class='bx bxs-phone'></i> Phone: +94 112 345 678</p>
                <p><i class='bx bxs-envelope'></i> Email: info@skillproinstitute.lk</p>
                <p><i class='bx bxl-whatsapp'></i> WhatsApp: +94 712 345 678</p>
                <p><i class='bx bxs-fax'></i> Fax: +94 112 345 679</p>
                <p><i class='bx bxl-facebook'></i> Facebook: SkillProInstituteSL</p>
                <p><i class='bx bxl-instagram'></i> Instagram: @skillproinstitute</p>
                <p><i class='bx bxs-map'></i> Address: 123 Vocational Road, Colombo 07, Sri Lanka</p></strong>
            </div>
            <a href="Contactus1.php" class="next-page"><strong>Next Page</strong></a>
        </div>
    </main>
    <!-- Ending Main Class HTML Part -->

    <!-- Starting Footer Section in Contactus Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!--Ending Footer Section in Contactus Page -->
</body>
</html>