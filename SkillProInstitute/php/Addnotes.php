<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $title = $_POST['title'];
    $student_id = 1; 
    
    // File upload handling
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true); 
    }

    $fileName = basename($_FILES["note_image"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;

    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $allowedTypes = array("jpg", "jpeg", "png", "gif");

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["note_image"]["tmp_name"], $targetFilePath)) {
            $sql = "INSERT INTO notes (student_id, title, image_path) VALUES ('$student_id', '$title', '$targetFilePath')";
            if ($conn->query($sql)) {
                $msg = "Note uploaded successfully!";
            } else {
                $msg = "Database error: " . $conn->error;
            }
        } else {
            $msg = "Error uploading file.";
        }
    } else {
        $msg = "Only JPG, JPEG, PNG, GIF files allowed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Notes</title>
    <link rel="stylesheet" href="../css/Addnotes.css">
</head>
<body>
    <!-- Starting Header Section in Add notes page -->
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
    <!-- Ending  Header Section in Add notes page -->

    <!-- Starting Main Body Part -->
<main style="flex:1; display:flex; justify-content:center; align-items:center; flex-direction:column;">
    <h2><strong>Add Notes</strong></h2>
    <form action="" method="post" enctype="multipart/form-data" style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Select Image:</label><br>
        <input type="file" name="note_image" accept="image/*" required><br><br>

        <button type="submit"><strong>Upload Note</strong></button>
    </form>
    <p style="color:green;"><?php echo $msg; ?></p>
</main>
<!-- Ending Main Body Part -->
<!-- Starting Footer Section in Add notes page -->
<footer>
    <p>&copy;2025 SkillPro Institute. All Rights Reserved</p>
</footer>
<!-- Ending Footer Section in Add Notes Page -->
</body>
</html>
