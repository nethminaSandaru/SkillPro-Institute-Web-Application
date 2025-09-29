<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Notice Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/Addnotice.css">
</head>
<body>
    <!-- Starting Header Section In Add Notice Page -->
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
    <!-- Closing Header Section in Add notice Page -->

    <!-- Starting Notice box php operations -->
    <div class="container">
        <?php
       
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $statusMessage = '';
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $message = trim($_POST['message'] ?? '');
            $date = trim($_POST['date'] ?? '');

            // Validate inputs
            if (empty($message) || empty($date)) {
                $statusMessage = '<div class="alert alert-danger" role="alert">Please fill in all fields.</div>';
            } else {
                // Database connection
                $conn = new mysqli("localhost", "root", "", "skillpro");
                if ($conn->connect_error) {
                    $statusMessage = '<div class="alert alert-danger" role="alert">Connection failed: ' . $conn->connect_error . '</div>';
                } else {
                    // Use prepared statement for security
                    $stmt = $conn->prepare("INSERT INTO `adnotice` (Message, Date) VALUES (?, ?)");
                    if (!$stmt) {
                        $statusMessage = '<div class="alert alert-danger" role="alert">Prepare failed: ' . $conn->error . '</div>';
                    } else {
                        $stmt->bind_param("ss", $message, $date);
                        if ($stmt->execute()) {
                            $statusMessage = '<div class="alert alert-success" role="alert">Notice added successfully!</div>';
                        } else {
                            $statusMessage = '<div class="alert alert-danger" role="alert">Error adding notice: ' . $stmt->error . '</div>';
                        }
                        $stmt->close();
                    }
                    $conn->close();
                }
            }
        }
        ?>

        <?php echo $statusMessage; ?>

        <h2 class="text-center my-4"><strong>Make Notice</strong></h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="notice-form mb-4">
            <div class="mb-3">
                <label for="message" class="form-label">Message:</label>
                <input type="text" class="form-control" id="message" name="message" value="<?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?>" required maxlength="255">
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date:</label>
                <input type="date" class="form-control" id="date" name="date" value="<?php echo isset($_POST['date']) ? htmlspecialchars($_POST['date']) : ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3"><strong>Submit Notice</strong></button>
        </form>
        <a href="admindashbrd.php" class="btn btn-outline-primary mt-4"><strong>Back To Previous Page</strong></a>
    </div>
    <!-- Starting Footer Section in Add Notice Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
   <!-- Closing Footer Section in Add Notice Pages -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>