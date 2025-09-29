<?php
session_start();
require_once('./conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $first = $_POST['first'];
    $second = $_POST['second'];
    $third = $_POST['third'];
    $city = $_POST['city'];
    $password = $_POST['password'];
    $dob = $_POST['dob'];

    // validation
    if (!empty($name) && !empty($email) && !empty($phone) && !empty($password)) {
        //  hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        //  use prepared statement to avoid SQL injection
        $sql = "INSERT INTO student (name, email, phone, FirststreetAddress, SecondstreetAddress, ThirdstreetAddress, City, password, DOB) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssissssss", $name, $email, $phone, $first, $second, $third, $city, $hashedPassword, $dob);

        if ($stmt->execute()) {
            echo "<script>alert('Registration Successful!'); window.location='studentlogin.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "<script>alert('Please fill all required fields.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Register</title>
    <link rel="stylesheet" href="../css/newstudentreg.css">
</head>
<body>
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
<div class="container">
    <div class="register-box">
        <h2><strong>Student Register</strong></h2>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="number" name="phone" placeholder="Phone Number" required>
            <input type="text" name="first" placeholder="First Street Address">
            <input type="text" name="second" placeholder="Second Street Address">
            <input type="text" name="third" placeholder="Third Street Address">
            <input type="text" name="city" placeholder="City">
            <input type="date" name="dob" required>
            <input type="password" name="password" placeholder="Password" required>
            
            <button type="submit"><strong>Register</strong></button>
        </form>
        <p>Have you already an account? <a href="studentlogin.php"><strong>Login Here</strong></a></p>
    </div>
</div>

<footer>
    <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
</footer>

</body>
</html>
