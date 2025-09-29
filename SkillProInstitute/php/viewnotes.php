<?php
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM notes ORDER BY uploaded_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Notes</title>
    <link rel="stylesheet" href="../css/Addnotes.css">
</head>
<body>
 <!-- Starting View Notes Page Header Section -->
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
                        <li><a href="newstudentregister.php">Student Sign Up</a></li>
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
<!-- Ending View Notes Page Header Section -->
<!-- Starting Main Class -->
<main style="flex:1; padding:20px;">
    <h2><strong>Uploaded Notes</strong></h2>
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:20px;">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div style='border:1px solid #ccc; padding:10px; border-radius:10px; background:#fff;'>";
                echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
                echo "<img src='" . $row['image_path'] . "' alt='Note Image' style='width:100%; height:auto; border-radius:8px;'>";
                echo "<p><small>Uploaded at: " . $row['uploaded_at'] . "</small></p>";
                
                // Download button
                echo "<a href='" . $row['image_path'] . "' download style='display:inline-block; margin-top:10px; padding:8px 12px; background:#11b0f0; color:#fff; text-decoration:none; border-radius:5px;'>Download</a>";
                
                echo "</div>";
            }
        } else {
            echo "<p>No notes uploaded yet.</p>";
        }
        ?>
    </div>
</main>
<!-- Finishing Main Class -->
<!--  Starting View Notes Page Footer Section -->
<footer>
    <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
</footer>
<!--  Ending View Notes Page Footer Section -->
</body>
</html>
