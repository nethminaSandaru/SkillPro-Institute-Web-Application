<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SkillPro Institute</title>
    <link rel="stylesheet" href="../css/AdminDashboard.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <!-- Starting Header Section in Admin Dashboard Page -->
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
                        <li><a href="newstudentregister.php">Student Sign Up</a></li>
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
    <!-- Ending Header Section in Admin Dashboard Page -->

   <!-- Starting Main Class In HTML  -->
    <main class="dashboard">
       <div class="boxes top-row">
            <a href="Searchstudent.php" class="box">
                <img src="../image/Search.jpg" alt="Search Student">
                <p><strong>Search/Manage Student</strong></p>
            </a>
            <a href="viewcomplaintad.php" class="box">
                <img src="../image/makecomplaint.jpg" alt="View Complaint">
                <p><strong>View Complaint</strong></p>
            </a>
            <a href="viewquestion.php" class="box">
                <img src="../image/makequestion.jpg" alt="View Question">
                <p><strong>View Question</strong></p>
            </a>
        </div>
        <div class="boxes middle-row">
            <a href="SearchInstructor.php" class="box">
                <img src="../image/viewquestion.webp" alt="View Instructors">
                <p><strong>View Instructors</strong></p>
            </a>
            <a href="Manageinstructor.php" class="box">
                <img src="../image/handle.png" alt="Handle Instructors">
                <p><strong>Handle Instructors</strong></p>
            </a>
            <a href="Managecourse.php" class="box">
                <img src="../image/chose.png" alt="Manage Courses">
                <p><strong>Manage Courses</strong></p>
            </a>
        </div>
        <div class="boxes bottom-row">
            <a href="SearchInstructor.php" class="box">
                <img src="../image/handle.png" alt="Manage Students">
                <p><strong>Search Instructor</strong></p>
            </a>
            <a href="Addnotice.php" class="box">
                <img src="../image/addicon.png" alt="Add Notice">
                <p><strong>Add Notice</strong></p>
            </a>
        </div>
    </main>
  <!-- Ending Main Class in HTML Part -->

  <!-- Starting Footer Section in Admin Dashboard Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!-- Closing Footer Section in Admin Dashboard Page -->
</body>
</html>