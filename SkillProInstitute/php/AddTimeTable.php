<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "skillpro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

// Handle Upload
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_FILES["timetable_image"])) {
    $title = $_POST['title'];
    $uploaded_by = "Lecturer1"; // Replace with SESSION lecturer id/name

    // File Upload
    $targetDir = "timetable_uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["timetable_image"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    $allowedTypes = array("jpg", "jpeg", "png", "gif");

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["timetable_image"]["tmp_name"], $targetFilePath)) {
            $sql = "INSERT INTO timetable (title, image_path, uploaded_by) VALUES ('$title', '$targetFilePath', '$uploaded_by')";
            if ($conn->query($sql)) {
                $msg = "Time Table uploaded successfully!";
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

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT image_path FROM timetable WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        unlink($row['image_path']); // remove file
    }
    $conn->query("DELETE FROM timetable WHERE id=$id");
    header("Location: addtimetable.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Time Table</title>
    <link rel="stylesheet" href="../css/Addnotes.css">
</head>
<body>
    <!-- Starting Header Section in Add Time Table Page -->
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
    <!-- Ending Header Section in Add Time Table Page -->

    <!-- Starting Main Body Part -->
<main style="flex:1; padding:20px;">
    <h2><strong>Add Time Table</strong></h2>
    <form action="" method="post" enctype="multipart/form-data" style="background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Select Time Table Image:</label><br>
        <input type="file" name="timetable_image" accept="image/*" required><br><br>

        <button type="submit">Upload</button>
    </form>
    <p style="color:green;"><?php echo $msg; ?></p>

    <h3 style="margin-top:30px;">Existing Time Tables</h3>
    <table border="1" cellpadding="10" style="background:#fff; border-collapse:collapse; width:100%;">
        <tr>
            <th><strong>ID</strong></th>
            <th><strong>Title</strong></th>
            <th><strong>Preview</strong></th>
            <th><strong>Uploaded At</strong></th>
            <th><strong>Action</strong></th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM timetable ORDER BY uploaded_at DESC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".htmlspecialchars($row['title'])."</td>";
                echo "<td><img src='".$row['image_path']."' style='width:120px;'></td>";
                echo "<td>".$row['uploaded_at']."</td>";
                echo "<td><a href='?delete=".$row['id']."' style='color:red;' onclick=\"return confirm('Delete this time table?');\">Delete</a></td>";
                echo "</tr>";
            }
        }
        ?>
    </table>
</main>
<!-- Ending Main Body Part -->
<!--Starting Footer Section in Add Time Table Page  -->
<footer>
    <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
</footer>
<!-- Ending Footer Section in Add Time Table Page -->
</body>
</html>
