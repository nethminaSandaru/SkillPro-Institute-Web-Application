<?php
session_start();// Start a new or resume an existing session
require_once('./conn.php'); // Include the database connection file

// Check if the login form was submitted
if (isset($_POST['submit'])) {
    $sEmail = mysqli_real_escape_string($conn, $_POST['Email']); 
    $spassword = mysqli_real_escape_string($conn, $_POST['password']);

    $select = "SELECT * FROM instructor WHERE Email='{$sEmail}' AND password='{$spassword}' AND status='1' LIMIT 1";  // SQL query to find instructor with matching email, password, and approved status

    $result = mysqli_query($conn, $select);
    if ($result) {
        if (mysqli_num_rows($result) == 1) {
            $staffmem = mysqli_fetch_assoc($result);
            $IsAvailable = $staffmem['status'];
            if ($IsAvailable == 0) {                                      // Status handling
                echo "<script>alert('Still not response')</script>";
            } elseif ($IsAvailable == 1) {
                $_SESSION['Email'] = $sEmail;
                echo "<script>alert('Login Successfully!')</script>";
                echo "<script>window.location.href='instructordashboard.php';</script>";
            } else {
                echo "<script>alert('Application was Reject!')</script>";
            }
        } else {
            echo "<script>alert('Login not successful')</script>";
        }
    } else {
        echo "<script>alert('Connection error: " . mysqli_error($conn) . "')</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="../css/instrctorLogin.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <!--Starting Header Section in Instrctor Page -->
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
    <!--Closing Header Section in Instrctor Page -->

    <!--Starting Login Form HTML Part -->
    <main>
        <div class="login-container">
            <h2><strong>Instructor Login</strong></h2>
            <form method="POST">
                <input type="email" name="Email" placeholder="Enter Your Email" required />
                <input type="password" name="password" placeholder="Enter Your Password" id="password" required />
                <label>
                    <input type="checkbox" onclick="togglePassword()"> Show Password
                </label>
                <input type="submit" name="submit" value="Login" />
                <p><strong>Don't have an account?</strong><a href="signup_customer.php"><strong>Register Now</strong></a></p>
            </form>
        </div>
    </main>
   <!--Closing Login Form HTML Part -->

   <!--Starting Footer Section in Instrctor Login Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
   <!--Closing Footer Section in Instrctor Login Page -->

   <!-- Creating Show Password Box Function -->
    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }
    </script>
    <!-- Finishing Show Password Box Function -->
</body>
</html>