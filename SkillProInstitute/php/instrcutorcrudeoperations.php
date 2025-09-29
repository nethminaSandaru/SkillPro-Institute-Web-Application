<?php
session_start();
$conn = new mysqli("localhost", "root", "", "skillpro");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// --- Search for View ---
if (isset($_POST['search_view'])) {
    $email = $_POST['email_view'];
    $name = $_POST['name_view'];

    $sql = "SELECT * FROM instructor WHERE Email=? AND Name=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $result_view = $stmt->get_result();
}

// --- Search for Update ---
if (isset($_POST['search_update'])) {
    $email = $_POST['email_update'];
    $name = $_POST['name_update'];

    $sql = "SELECT * FROM instructor WHERE Email=? AND Name=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $result_update = $stmt->get_result();
}

// --- Update Instructor ---
if (isset($_POST['update_instructor'])) {
    $id = $_POST['id'];
    $name = $_POST['Name'];
    $email = $_POST['Email'];
    $phone = $_POST['phone'];
    $job = $_POST['JOBTitle'];
    $status = $_POST['status'];

    $sql = "UPDATE instructor SET Name=?, Email=?, phone=?, JOBTitle=?, status=? WHERE ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssisi", $name, $email, $phone, $job, $status, $id);

    if ($stmt->execute()) {
        $message = "Instructor updated successfully!";
    } else {
        $message = "Error updating instructor!";
    }
}

// --- Search for Delete ---
if (isset($_POST['search_delete'])) {
    $email = $_POST['email_delete'];
    $name = $_POST['name_delete'];

    $sql = "SELECT * FROM instructor WHERE Email=? AND Name=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $result_delete = $stmt->get_result();
}

// --- Delete Instructor ---
if (isset($_POST['delete_instructor'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM instructor WHERE ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Instructor deleted successfully!";
    } else {
        $message = "Error deleting instructor!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Instructors</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/Searchstudent.css">
</head>
<body>
<!-- Starting in Header Section In Search Instrctor  -->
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
   <!-- Ending Header Section  in Search Instrctor page -->
   <!-- Starting Main Class -->
<main class="container mt-5 pt-5">
    <h2 class="mb-3"><strong>Manage Instructor Records</strong></h2>
    <p class="text-success fw-bold"><?= $message ?></p>

    <!-- VIEW Section -->
    <section class="section mb-4">
        <h3>Search Instructor (View)</h3>
        <form method="POST" class="d-flex gap-2 mb-3">
            <input type="text" name="email_view" class="form-control" placeholder="Enter Email" required>
            <input type="text" name="name_view" class="form-control" placeholder="Enter Name" required>
            <input type="submit" name="search_view" value="Search" class="btn btn-primary">
        </form>

        <?php if (!empty($result_view) && $result_view->num_rows > 0) { ?>
        <table class="table table-bordered">
            <tr class="table-secondary">
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Job Title</th><th>Status</th>
            </tr>
            <?php while($row = $result_view->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['ID'] ?></td>
                <td><?= $row['Name'] ?></td>
                <td><?= $row['Email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['JOBTitle'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
    </section>

    <!-- UPDATE Section -->
    <section class="section mb-4">
        <h3>Search Instructor (Update)</h3>
        <form method="POST" class="d-flex gap-2 mb-3">
            <input type="text" name="email_update" class="form-control" placeholder="Enter Email" required>
            <input type="text" name="name_update" class="form-control" placeholder="Enter Name" required>
            <input type="submit" name="search_update" value="Search" class="btn btn-primary">
        </form>

        <?php if (!empty($result_update) && $result_update->num_rows > 0) { ?>
        <form method="POST">
        <table class="table table-bordered">
            <tr class="table-secondary">
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Job Title</th><th>Status</th><th>Action</th>
            </tr>
            <?php while($row = $result_update->fetch_assoc()) { ?>
            <tr>
                <td><input type="text" name="id" class="form-control" value="<?= $row['ID'] ?>" readonly></td>
                <td><input type="text" name="Name" class="form-control" value="<?= $row['Name'] ?>"></td>
                <td><input type="email" name="Email" class="form-control" value="<?= $row['Email'] ?>"></td>
                <td><input type="text" name="phone" class="form-control" value="<?= $row['phone'] ?>"></td>
                <td><input type="text" name="JOBTitle" class="form-control" value="<?= $row['JOBTitle'] ?>"></td>
                <td><input type="text" name="status" class="form-control" value="<?= $row['status'] ?>"></td>
                <td><button type="submit" name="update_instructor" class="btn btn-outline-info">Update</button></td>
            </tr>
            <?php } ?>
        </table>
        </form>
        <?php } ?>
    </section>

    <!-- DELETE Section -->
    <section class="section mb-4">
        <h3>Search Instructor (Delete)</h3>
        <form method="POST" class="d-flex gap-2 mb-3">
            <input type="text" name="email_delete" class="form-control" placeholder="Enter Email" required>
            <input type="text" name="name_delete" class="form-control" placeholder="Enter Name" required>
            <input type="submit" name="search_delete" value="Search" class="btn btn-primary">
        </form>

        <?php if (!empty($result_delete) && $result_delete->num_rows > 0) { ?>
        <form method="POST">
        <table class="table table-bordered">
            <tr class="table-secondary">
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Job Title</th><th>Status</th><th>Action</th>
            </tr>
            <?php while($row = $result_delete->fetch_assoc()) { ?>
            <tr>
                <td><input type="hidden" name="id" value="<?= $row['ID'] ?>"><?= $row['ID'] ?></td>
                <td><?= $row['Name'] ?></td>
                <td><?= $row['Email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['JOBTitle'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <button type="submit" name="delete_instructor" class="btn btn-outline-danger"
                      onclick="return confirm('Are you sure you want to delete this record?');">Delete</button>
                </td>
            </tr>
            <?php } ?>
        </table>
        </form>
        <?php } ?>
    </section>

    <!-- Starting in Back Button operations-->
    <a href="instructordashboard.php"><button type="button" class="btn btn-outline-success">Back To Previous Page</button></a>
    <!-- Closing in  Back Button Opearation -->
</main>

<!-- Starting Footer Section In Search Instrcutor Page -->
<footer class="mt-5 p-3 bg-light text-center">
    <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
</footer>
<!-- Ending Footer Section in Search Instrcutor Page  -->
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
