<?php
// Database connection details (assuming default local setup; adjust as needed)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "skillpro";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create table if it doesn't exist
$createTableSQL = "CREATE TABLE IF NOT EXISTS courseregstudent (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coursename VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL,
    NIC VARCHAR(100) NOT NULL,
    phone VARCHAR(100) NOT NULL,
    studentname VARCHAR(100) NOT NULL
)";
if (!$conn->query($createTableSQL)) {
    die("Error creating table: " . $conn->error);
}

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $coursename = $_POST['coursename'];
    $email = $_POST['email'];
    $nic = $_POST['nic'];
    $phone = $_POST['phone'];
    $studentname = $_POST['studentname'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO courseregstudent (coursename, Email, NIC, phone, studentname) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sssss", $coursename, $email, $nic, $phone, $studentname);

    // Execute
    if ($stmt->execute()) {
        $success_message = "Student registered successfully!";
    } else {
        $error_message = "Error: " . $stmt->error;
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
    <title>Register Student - SkillPro Institute</title>
    <!-- Starting Style Part In This Page -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #e6e6fa, #9370db);
            color: #080808;
            height: 120vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
        }

        /* Header */
        header {
            background-color: #f9faf7;
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 32px;
            font-weight: bold;
            transition: 0.3s ease-in-out;
        }

        .logo:hover {
            transform: scale(1.1);
        }

        .logo span {
            color: #070707;
        }

        /* Navbar */
        .navbar {
            list-style: none;
            display: flex;
            gap: 1rem;
        }

        .navbar li {
            position: relative;
        }

        .navbar a {
            color: #121111;
            text-decoration: none;
            padding: 0.5rem;
            display: block;
        }

        .navbar .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 2.5rem;
            background-color: #fff;
            color: #000;
            min-width: 180px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .dropdown-menu li a {
            color: #000;
            padding: 0.5rem 1rem;
        }

        .dropdown-menu li a:hover {
            background-color: #f2f2f2;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            background-color: #e0e0e0;
            font-size: 1rem;
            color: #090909;
            margin-top: auto;
            border-top: 1px solid #ccc;
            width: 100%;
            position: fixed;
            bottom: 0;
        }

        /* Form Styles */
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
            margin: 100px auto 100px; /* Increased margin-top and margin-bottom for more gap */
            text-align: center;
        }

        .form-container h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        .form-group {
            margin-bottom: 1rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 1.5rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-submit {
            background: #4CAF50;
            color: white;
        }

        .btn-submit:hover {
            background: #45a049;
        }

        .btn-back {
            background: #f2f2f2;
            color: #333;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #e0e0e0;
        }

        .message {
            margin-top: 1rem;
            font-weight: bold;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
    <!-- Ending Style Part Course Register Student Page -->
</head>
<body>
    <!-- Starting Header Section in Course Register student Page -->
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
    <!--Ending Header Section in Course Register student Page -->

    <!-- Starting Register Form Section -->
    <div class="form-container">
        <h2><strong>Register Student</strong></h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="coursename"><strong>Course Name</strong></label>
                <input type="text" id="coursename" name="coursename" required>
            </div>
            <div class="form-group">
                <label for="email"><strong>Email</strong></label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="nic"><strong>NIC</strong></label>
                <input type="text" id="nic" name="nic" required>
            </div>
            <div class="form-group">
                <label for="phone"><strong>Phone</strong></label>
                <input type="text" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="studentname"><strong>Student Name</strong></label>
                <input type="text" id="studentname" name="studentname" required>
            </div>
            <div class="buttons">
                <button type="submit" class="btn btn-submit"><strong>Submit</strong></button>
                <a href="homepage.php" class="btn btn-back"><strong>Back To Previous Page</strong></a>
            </div>
        </form>
        <?php if ($success_message): ?>
            <p class="message success"><?php echo $success_message; ?></p>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <p class="message error"><?php echo $error_message; ?></p>
        <?php endif; ?>
    </div>
   <!-- Ending Register Box Part -->
   <!-- Starting Footer Section in Course Register Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!-- Ending Footer Section in Course Register Page -->
</body>
</html>