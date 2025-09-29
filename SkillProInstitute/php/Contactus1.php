<?php
session_start(); // Start a new or resume an existing session
require_once('./conn.php');  // Include the database connection file

// Check if the Contactus1 form was submitted
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $date = date('Y-m-d H:i:s'); 

    
    $userDate = isset($_POST['Date']) ? $_POST['Date'] : '';
    if (!empty($userDate)) {
        $date = date('Y-m-d H:i:s', strtotime($userDate));
    }

    $insert = "INSERT INTO complain (name, email, message, date) VALUES ('$name', '$email', '$message', '$date')";

    if (mysqli_query($conn, $insert)) {
        echo "<script>alert('Inquiry submitted successfully!'); window.location.href='contactus.php';</script>";
    } else {
        echo "<script>alert('Error submitting inquiry: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - SkillPro Institute</title>
    <link rel="stylesheet" href="../css/contactus1.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <!-- Starting Header section in Contactus 01 page -->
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
   <!--Closing  Header section in Contactus 01 page -->

 <!-- Starting Main Container part -->
    <main>
        <div class="contact-container">
            <h2><strong>Contact Us</strong></h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="date" name="Date" placeholder="Select Your Date" required>
                <textarea name="message" placeholder="Your Message" required></textarea>
                <input type="submit" name="submit" value="Submit">
            </form>
            <a href="Contactus.php" class="previous-page"><strong>Previous Page</strong></a>
        </div>
    </main>
<!-- Closing Main Container part -->

<!-- Starting  Footer section in Contactus 01 page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
<!-- Closing  Footer section in Contactus 01 page -->
</body>
</html>