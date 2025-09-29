<?php
session_start(); // Start a new or resume an existing session
require_once('./conn.php'); // Include the database connection file

// Check if the Register form was submitted
if (isset($_POST['submit'])) {
    $sName = mysqli_real_escape_string($conn, $_POST['Name']);
    $sEmail = mysqli_real_escape_string($conn, $_POST['Email']);
    $spassword = mysqli_real_escape_string($conn, $_POST['password']);
    $sNIC = mysqli_real_escape_string($conn, $_POST['NIC']);
    $sGender = mysqli_real_escape_string($conn, $_POST['Gender']);
    $sphone = mysqli_real_escape_string($conn, $_POST['phone']);
    $sJOBTitle = mysqli_real_escape_string($conn, $_POST['JOBTitle']);

    $Insert = "INSERT INTO instructor(Name, Email, password, NIC, Gender, phone, JOBTitle, status) VALUES('$sName', '$sEmail', '$spassword', '$sNIC', '$sGender', '$sphone', '$sJOBTitle', 1)";

    if (mysqli_query($conn, $Insert)) {
        echo "<script>alert('Staff has Created Successfully!'); window.location.href = 'InstrctorLogin.php';</script>";
        exit();
    } else {
        echo "<script>alert('Staff has not Created Successfully: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Register</title>
    <link rel="stylesheet" href="../css/instrctorreg.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <!-- Starting Instructor Register page in  Header Section -->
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
   <!--Ending Instructor Register page in  Header Section -->

   <!-- Starting Register Form -->
    <main>
        <div class="form-container">
            <h2><strong>Staff Registration</strong></h2>
            <form method="POST"> 
                <input type="text" name="Name" placeholder="Enter your Full Name" required />
                <input type="email" name="Email" placeholder="Enter your Email" required />
                <input type="password" name="password" placeholder="Enter your Password" required />
                <input type="text" name="NIC" placeholder="Enter your NIC" required />
                <select name="Gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <input type="tel" name="phone" placeholder="Enter Phone Number" required />
                <select name="JOBTitle" required>
                    <option value="" disabled selected>Select Job Title</option>
                    <option value="Lecture">Lecture</option>
                    <option value="Senior Lecture">Senior Lecture</option>
                    <option value="Academic Head">Academic Head</option>
                    <option value="Trainer Lecture">Trainer Lecture</option>
                </select>
                <input type="submit" name="submit" value="Register" />
            </form>
        </div>
    </main>
   <!-- Closing Main Section -->

   <!-- Starting Footer Section In Instrctor Register Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!--Ending Footer Section In Instrctor Register Page -->
</body>
</html>