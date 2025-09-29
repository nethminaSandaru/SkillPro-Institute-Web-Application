<?php
require_once('./conn.php');  // Include the database connection file

$instrctor_list = '';
$query = "SELECT * FROM instructor ORDER BY Name";
$instrctor = mysqli_query($conn, $query);

if ($instrctor) {
    while ($instrctor1 = mysqli_fetch_assoc($instrctor)) {
        $instrctor_list .= "<tr>";
        $instrctor_list .= "<td>{$instrctor1['Name']}</td>";
        $instrctor_list .= "<td>{$instrctor1['Email']}</td>";
        $instrctor_list .= "<td>{$instrctor1['NIC']}</td>";
        $instrctor_list .= "<td>{$instrctor1['Gender']}</td>";
        $instrctor_list .= "<td>{$instrctor1['phone']}</td>";
        $instrctor_list .= "<td>{$instrctor1['JOBTitle']}</td>";

        $status = isset($instrctor1['status']) ? $instrctor1['status'] : 1;

        if ($status == 1) {
            $instrctor_list .= "<td><span class='status active'>Work</span></td>";
            $instrctor_list .= "<td><a href='./handleinstructor.php?ID={$instrctor1['ID']}&status=0'><button class='btn deactivate'>Deactivate</button></a></td>";
        } else {
            $instrctor_list .= "<td><span class='status inactive'>Not Available</span></td>";
            $instrctor_list .= "<td><a href='./handleinstructor.php?ID={$instrctor1['ID']}&status=1'><button class='btn activate'>Activate</button></a></td>";
        }

        $instrctor_list .= "</tr>";
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/Manageinst.css">
  <title>Manage Instrctor Dashboard</title>
</head>
<body>
     <!--Starting Header Section in Manage Instrcutor Page -->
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
    <!--  Ending Header Section in Manage Instrcutor Page -->

    <!-- Starting Dashboard Section in Manage Instrcutor Page-->
    <section class="dashboard">
        <h1 class="heading"><strong>Current Instructor List</strong></h1>

        <!-- Back Button -->
        <div class="back-btn-wrapper">
            <button class="btn back-btn" onclick="window.history.back()"><strong>⬅ Back</strong></button>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th><strong>Name</strong></th>
                    <th><strong>Email</strong></th>
                    <th><strong>NIC</strong></th>
                    <th><strong>Gender</strong></th>
                    <th><strong>Phone</strong></th>
                    <th><strong>Job Title</strong></th>
                    <th><strong>Status</strong></th>
                    <th><strong>Action</strong></th>
                </tr>
            </thead>
            <tbody>
              <?php echo $instrctor_list; ?>
            </tbody>
        </table>
    </section>
   <!-- Ending Dashboard Section in Manage Instrcutor Page -->

   <!-- Starting Footer Section in Manage Instrcutor Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
    <!--Ending Footer Section in Manage Instrcutor Page -->
</body>
</html>
