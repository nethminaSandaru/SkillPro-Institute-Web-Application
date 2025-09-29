<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Complain Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/viewcomplain.css">
</head>
<body>
    <!-- Starting Header Section in View Complaint Page  -->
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
   <!-- Finishing Header Section in View Complaint Page -->

   <!-- Starting View Table Section In View Complain Page -->
    <div class="table-container">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th><strong>Name</strong></th>
                    <th><strong>Email</strong></th>
                    <th><strong>Message</strong></th>
                    <th><strong>Date</strong></th>
                </tr>
            </thead>
            <tbody>
                <!-- Starting php Operation View Complaint Page -->
                <?php
                    // Connect to the MySQL database
                    $conn = new mysqli("localhost", "root", "", "skillpro");
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    // SQL query to select Name, Email, Message, and Date from 'complain' table
                    $sql = "SELECT Name, Email, Message, Date FROM complain";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {    // Loop through each row and output table data
                            echo "<tr><td>" . $row["Name"] . "</td><td>" . $row["Email"] . "</td><td>" . $row["Message"] . "</td><td>" . $row["Date"] . "</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No complaints found</td></tr>";  // If no rows found, show a message in one table row
                    }
                    $conn->close();
                ?>
                <!-- Finishing PHP Operation in View Complaint Page -->
            </tbody>
        </table>
        <a href="instructordashboard.php" class="btn btn-outline-secondary"><strong>Back To Previous Page</strong></a>
    </div>
    <!-- Ending View Table Section In View Complain Page -->

    <!-- Starting Footer Section In View Complain Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!--Ending  Footer Section In View Complain Page  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>