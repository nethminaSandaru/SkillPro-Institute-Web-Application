<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course / Degree</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/Managecourse.css">
</head>
<body>
    <!-- Starting Header Section In Manage Course Page -->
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
    <!-- Ending Header Section In Manage Course Page -->

    <!-- Starting Courses operation -->
    <div class="container">
        <?php
        
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $statusMessage = '';
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $subject = trim($_POST['subject'] ?? '');
            $ugcApprove = trim($_POST['ugcApprove'] ?? '');
            $timeDuration = trim($_POST['timeDuration'] ?? '');
            $price = trim($_POST['price'] ?? '');
            $sponsoredUni = trim($_POST['sponsoredUni'] ?? '');

            // Validate inputs
            if (empty($subject) || empty($ugcApprove) || empty($timeDuration) || empty($price) || empty($sponsoredUni)) {
                $statusMessage = '<div class="alert alert-danger" role="alert">Please fill in all fields.</div>';
            } else {
                // Database connection
                $conn = new mysqli("localhost", "root", "", "skillpro");
                if ($conn->connect_error) {
                    $statusMessage = '<div class="alert alert-danger" role="alert">Connection failed: ' . $conn->connect_error . '</div>';
                } else {
                    // Use prepared statement for security
                    $stmt = $conn->prepare("INSERT INTO `course` (Subject, ugcApprove, timeDuration, price, spouni) VALUES (?, ?, ?, ?, ?)");
                    if (!$stmt) {
                        $statusMessage = '<div class="alert alert-danger" role="alert">Prepare failed: ' . $conn->error . '</div>';
                    } else {
                        $stmt->bind_param("sssss", $subject, $ugcApprove, $timeDuration, $price, $sponsoredUni);
                        if ($stmt->execute()) {
                            $statusMessage = '<div class="alert alert-success" role="alert">Course added successfully!</div>';
                        } else {
                            $statusMessage = '<div class="alert alert-danger" role="alert">Error adding course: ' . $stmt->error . '</div>';
                        }
                        $stmt->close();
                    }
                    $conn->close();
                }
            }
        }
        ?>

        <?php echo $statusMessage; ?>
       
        <h2 class="text-center my-4"><strong>Add Course / Degree</strong></h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="course-form">
            <div class="mb-3">
                <label for="subject" class="form-label"><strong>Subject:</strong></label>
                <input type="text" class="form-control" id="subject" name="subject" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" required maxlength="100">
            </div>
            <div class="mb-3">
                <label for="ugcApprove" class="form-label"><strong>UGC Approve:</strong></label>
                <input type="text" class="form-control" id="ugcApprove" name="ugcApprove" value="<?php echo isset($_POST['ugcApprove']) ? htmlspecialchars($_POST['ugcApprove']) : ''; ?>" required maxlength="100">
            </div>
            <div class="mb-3">
                <label for="timeDuration" class="form-label"><strong>Time Duration:</strong></label>
                <input type="text" class="form-control" id="timeDuration" name="timeDuration" value="<?php echo isset($_POST['timeDuration']) ? htmlspecialchars($_POST['timeDuration']) : ''; ?>" required maxlength="100">
            </div>
            <div class="mb-3">
                <label for="price" class="form-label"><strong>Price:</strong></label>
                <input type="text" class="form-control" id="price" name="price" value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" required maxlength="100">
            </div>
            <div class="mb-3">
                <label for="sponsoredUni" class="form-label"><strong>Sponsored University:</strong></label>
                <input type="text" class="form-control" id="sponsoredUni" name="sponsoredUni" value="<?php echo isset($_POST['sponsoredUni']) ? htmlspecialchars($_POST['sponsoredUni']) : ''; ?>" required maxlength="100">
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3"><strong>Submit</strong></button>
        </form>
        <!-- Creating Back Button Operation In Manage Course Page -->
        <a href="AdminDashboard.php" class="btn btn-outline-primary mt-4"><strong>Back To Previous Page</strong></a>
        <!--Ending Back Button Operation In Manage Course Page -->
    </div>
    <!-- Starting Footer Section in Manage Course Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!-- Ending Footer Section in Manage Curse Page -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>