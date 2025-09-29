<?php
// DB Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "skillpro";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$sql = "SELECT * FROM courseregstudent 
        WHERE coursename LIKE '%$search%' 
        OR Email LIKE '%$search%' 
        OR NIC LIKE '%$search%' 
        OR phone LIKE '%$search%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="../css/instructordashbord.css">
</head>
<body>
    <!-- Starting Header section in Instrctor Dashboard -->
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
    <!-- Ending Header Section in Instcutor Dashboard  -->
<h2><strong>Assigned courses and students</strong></h2>
<!-- Starting Search Bar HTML Part -->
<form method="get" action="">
    <input type="text" name="search" placeholder="Search" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>
<!-- Ending Search Bar HTML Part -->
<!-- Table Start -->
<table>
    <tr>
        <th>Course Material</th>
        <th>(NIC)</th>
        <th>Email</th>
        <th>Phone</th>
        <th>studentname</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['coursename']."</td>
                    <td>".$row['NIC']."</td>
                    <td>".$row['Email']."</td>
                    <td>".$row['phone']."</td>
                    <td>".$row['studentname']."</td>
                 </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No records found</td></tr>";
    }
    ?>
</table>
<!-- Ending Table  -->
<!-- Navigation Boxes -->
<div class="card-container">
    <div class="card" onclick="window.location.href='AddTimeTable.php'">
        <img src="../image/TimeTable.jpg" alt="Add Time Tables">
        <p><strong>Add Time Tables</strong></p>
        <span class="popup">Click to add timetables</span>
    </div>
    <div class="card" onclick="window.location.href='viewnotice.php'">
        <img src="../image/announcementimg.webp" alt="Announcements">
        <p><strong>Announcements</strong></p>
        <span class="popup">Post announcements</span>
    </div>
    <div class="card" onclick="window.location.href='Addnotes.php'">
        <img src="../image/notes.jpg" alt="Course Notes">
        <p><strong>Course Notes</strong></p>
        <span class="popup">Upload course notes</span>
    </div>
</div>

<h3><strong>View Inquiries</strong></h3>
<div class="card-container">
    <div class="card" onclick="window.location.href='viewquestion.php'">
        <img src="../image/student.jpg" alt="Respond">
        <p><strong>Respond to student</strong></p>
        <span class="popup">Reply to student inquiries</span>
    </div>
    <div class="card" onclick="window.location.href='viewcomplain.php'">
        <img src="../image/adminimg.jpg" alt="Admin">
        <p></strong>Admin questions</strong></p>
        <span class="popup">Handle admin queries</span>
    </div>
</div>
<!-- Starting Footer  in Instructor Dashbord Page -->
<footer>
        <p>&copy;2025 SkillPro Institute. All Rights Reserved</p>
</footer>
    <!-- Ending Footer in Instructor Dashbord Page -->
</body>
</html>
<?php $conn->close(); ?>
