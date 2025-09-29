<?php
session_start();
$conn = new mysqli("localhost", "root", "", "skillpro");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE Email=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['admin'] = $email;
        header("Location: AdminHome.php");
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/adminlogin.css">
</head>
<body>
    <!-- Starting Header Section In Admin Login Page -->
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
    <!-- Closing Header Section in Admin Login Page -->

    <!-- Starting Login Box Div Class Part -->
    <div class="login-container">
        <form method="POST" class="login-box">
            <h2>Admin Login</h2>
            <?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>
            <div class="input-group">
                <label>Email</label>
                <input type="text" name="email" placeholder="Enter Email" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" id="password" name="password" placeholder="Enter Password" required>
            </div>
             <label>
                <input type="checkbox" id="showPassword"> Show Password
            </label>
            <button type="submit" name="login" class="btn"><strong>Login</strong></button>
        </form>
    </div>
    <!-- Ending Login Box Div Class Part -->

    <!-- Strarting Footer Section in Admin Sign In Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!-- Ending Footer Section In Admin Sign In Page -->

    <!-- Starting Show Password Box Script Operation Part -->
    <script>
        document.getElementById("showPassword").addEventListener("change", function() {
            const passwordField = document.getElementById("password");
            passwordField.type = this.checked ? "text" : "password";
        });
    </script>
    <!-- Ending Show Password Box Script Operation Part -->
</body>
</html>
