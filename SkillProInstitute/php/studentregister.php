<?php
$conn = new mysqli("localhost", "root", "", "skillpro");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $FirstStreetAddress = $_POST['FirstStreetAddress'];
    $SecondStreetAddress = $_POST['SecondStreetAddress'];
    $ThirdStreetAddress = $_POST['ThirdStreetAddress'];
    $City = $_POST['City'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $DOB = $_POST['DOB'];

    $sql = "INSERT INTO student (name, email, FirstStreetAddress, SecondStreetAddress, ThirdStreetAddress, City, password, phone, DOB) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssi", $name, $email, $FirstStreetAddress, $SecondStreetAddress, $ThirdStreetAddress, $City, $password, $phone, $DOB);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! Please login.');</script>";
    } else {
        echo "<script>alert('Error during registration.');</script>";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Register</title>
    <link rel="stylesheet" href="../css/studentregister.css">
</head>
<body>
    <!-- Starting in Header Section -->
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
    <!-- Ending  Header Section in Student Register Page -->
    <!-- Starting Register Form Function -->
    <main class="form-container"> 
        <h2><strong>Student Register</strong></h2>
        <form action="" method="POST">
            <input type="text" name="name" placeholder="Enter Your Name" required>
            <input type="email" name="email" placeholder="Enter Your Email" required>
            <input type="text" name="FirstStreetAddress" placeholder="First Street Address" required>
            <input type="text" name="SecondStreetAddress" placeholder="Second Street Address" required>
            <input type="text" name="ThirdStreetAddress" placeholder="Third Street Address" required>
            <input type="text" name="City" placeholder="City" required>
            <input type="password" name="password" placeholder="Enter Your Password" required>
            <input type="tel" name="phone" placeholder="Enter Your Phone" required>
            <input type="date" name="DOB" placeholder="Date of Birth" required>
            <button type="submit" name="register">Register</button>
            <p><strong>Already Have An Account?</strong></p>
            <a href="studentlogin.php"><strong>Login Now</strong></a>
        </form>
    </main>
    <!-- Ending Main Class Function -->
    <!--Starting Footer Section in Student Register Page  -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!-- Ending Footer Section in Student Register Page -->
</body>
</html>
