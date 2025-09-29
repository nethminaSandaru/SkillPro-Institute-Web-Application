<?php
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM question";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Questions</title>
    <link rel="stylesheet" href="../css/viewquestion.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Creating Header Section in View Question Page -->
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
    <!-- Finishing Header Section in View Question Page -->

    <!-- Starting View question Table Part -->
    <div class="container">
        <h2><strong>View Questions</strong></h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th><strong>ID</strong></th>
                    <th><strong>Email</strong></th>
                    <th><strong>NIC</strong></th>
                    <th><strong>Message</strong></th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["Email"] . "</td>";
                        echo "<td>" . $row["NIC"] . "</td>";
                        echo "<td>" . $row["Message"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No questions found</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
        <a href="instructordashboard.php" class="btn btn-primary back-btn"><strong>Back to Home</strong></a>
    </div>
    <!-- Ending View question Table Part -->

    <!-- Starting Footer Section in View Question Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!-- Finishing Footer Section in View Question Page -->
</body>
</html>