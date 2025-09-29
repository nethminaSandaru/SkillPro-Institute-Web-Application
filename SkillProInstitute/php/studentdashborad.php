<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/studentdashboard.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
</head>
<body>
    <!-- Starting Student Dashboard Header Section -->
    <header>
        <i><a href="welcome.php" class="logo">Skillpro<span>INSTITUTE</span></a></i>
        <nav>
            <ul class="navbar">
                <li><a href="welcome.php"><strong>Home</strong></a></li>
                <li><a href="Aboutus.php"><strong>About Us</strong></a></li>
                <li><a href="contactus.php"><strong>Contact Us</strong></a></li>
                <li class="dropdown">
                    <a href="#"> <strong>Sign Up</strong><i class='bx bx-chevron-down'></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="signup_customer.php"><strong>Student Sign Up</strong></a></li>
                        <li><a href="signup_staff.php"><strong>Staff Sign Up</strong></a></li>
                        
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#"><strong>Sign In</strong><i class='bx bx-chevron-down'></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="customerlogin.php"><strong>Student Sign In</strong></a></li>
                        <li><a href="signin_staff.php"><strong>Staff Sign In</strong></a></li>
                        <li><a href="signin_distributor.php"><strong>Admin Sign In</strong></a></li>
                    </ul>
                </li>
            </ul>
        </nav>
    </header>
   <!--Ending Student Dashboard Header Section -->
   <!-- Starting Main Class -->
    <main class="dashboard">
        <h1><strong>Student Dashboard</strong></h1>
        <div class="profile-container">
            <a href="Studentcrudeoperation.php" class="box profile-box">
                <img src="../image/personicon.jpg" alt="Profile">
                <p><strong>Profile</strong></p>
            </a>
        </div>
        <div class="boxes">
            <a href="Contactus1.php" class="box">
                <img src="../image/makecomplaint.jpg" alt="Make Complain">
                <p><strong>Make Complain</strong></p>
            </a>
            <a href="Makequestion.php" class="box">
                <img src="../image/makequestion.jpg" alt="Make Questions">
                <p><strong>Make Questions</strong></p>
            </a>
            <a href="viewnotice.php" class="box">
                <img src="../image/notic.jpg" alt="View Notice">
                <p><strong>View Notice</strong></p>
            </a>
        </div>
        <div class="boxes">
            <a href="viewtimetable.php" class="box">
                <img src="../image/Timetables.jpg" alt="Time Table">
                <p><strong>Time Table</strong></p>
            </a>
            <a href="calendar.php" class="box">
                <img src="../image/onecalendar.jpg" alt="Calendar">
                <p><strong>Calendar</strong></p>
            </a>
            <a href="other_courses.php" class="box">
                <img src="../image/filter.webp" alt="Other Courses">
                <p><strong>Other Courses</strong></p>
            </a>
        </div>
    </main>
    <!-- Ending Starting Main Class -->
   <!--Starting Footer Section in Student Dashboard -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!--Ending Footer Section in Student Dashboard -->
</body>
</html>