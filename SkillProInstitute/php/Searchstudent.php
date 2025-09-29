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

    $sql = "SELECT * FROM student WHERE Email=? AND name=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $result_view = $stmt->get_result();
}

// --- Search for Update ---
if (isset($_POST['search_update'])) {
    $email = $_POST['email_update'];
    $name = $_POST['name_update'];

    $sql = "SELECT * FROM student WHERE Email=? AND name=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $result_update = $stmt->get_result();
}

// --- Update Student ---
if (isset($_POST['update_student'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['Email'];
    $phone = $_POST['phone'];
    $city = $_POST['City'];

    $sql = "UPDATE student SET name=?, Email=?, phone=?, City=? WHERE ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $name, $email, $phone, $city, $id);

    if ($stmt->execute()) {
        $message = "Student updated successfully!";
    } else {
        $message = "Error updating student!";
    }
}

// --- Search for Delete ---
if (isset($_POST['search_delete'])) {
    $email = $_POST['email_delete'];
    $name = $_POST['name_delete'];

    $sql = "SELECT * FROM student WHERE Email=? AND name=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $name);
    $stmt->execute();
    $result_delete = $stmt->get_result();
}

// --- Delete Student ---
if (isset($_POST['delete_student'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM student WHERE ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Student deleted successfully!";
    } else {
        $message = "Error deleting student!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Students</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/Searchstudent.css">
</head>
<body>
<!-- Starting Header Section in Student Search Page -->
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
<!-- Ending Header Section In Student Search Page -->
<!-- Main Class Start -->
<main class="container mt-5 pt-5">
    <h2 class="mb-3"><strong>Manage Student Records</strong></h2>
    <p class="text-success fw-bold"><?= $message ?></p>

    <!-- SEARCH & VIEW Section Start-->
    <section class="section mb-4">
        <h3>Search Student (View)</h3>
        <form method="POST" class="d-flex gap-2 mb-3">
            <input type="text" name="email_view" class="form-control" placeholder="Enter Email" required>
            <input type="text" name="name_view" class="form-control" placeholder="Enter Name" required>
            <input type="submit" name="search_view" value="Search" class="btn btn-primary">
        </form>

        <?php if (!empty($result_view) && $result_view->num_rows > 0) { ?>
        <table class="table table-bordered">
            <tr class="table-secondary">
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th>
            </tr>
            <?php while($row = $result_view->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['ID'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['Email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['City'] ?></td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
    </section>
   <!-- SEARCH & VIEW Section End -->
   <!-- SEARCH & UPDATE Section Start -->
    <section class="section mb-4">
        <h3><strong>Search Student (Update)</strong></h3>
        <form method="POST" class="d-flex gap-2 mb-3">
            <input type="text" name="email_update" class="form-control" placeholder="Enter Email" required>
            <input type="text" name="name_update" class="form-control" placeholder="Enter Name" required>
            <input type="submit" name="search_update" value="Search" class="btn btn-primary">
        </form>

        <?php if (!empty($result_update) && $result_update->num_rows > 0) { ?>
        <form method="POST">
        <table class="table table-bordered">
            <tr class="table-secondary">
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Action</th>
            </tr>
            <?php while($row = $result_update->fetch_assoc()) { ?>
            <tr>
                <td><input type="text" name="id" class="form-control" value="<?= $row['ID'] ?>" readonly></td>
                <td><input type="text" name="name" class="form-control" value="<?= $row['name'] ?>"></td>
                <td><input type="email" name="Email" class="form-control" value="<?= $row['Email'] ?>"></td>
                <td><input type="text" name="phone" class="form-control" value="<?= $row['phone'] ?>"></td>
                <td><input type="text" name="City" class="form-control" value="<?= $row['City'] ?>"></td>
                <td><button type="submit" name="update_student" class="btn btn-outline-info"><strong>Update</strong></button></td>
            </tr>
            <?php } ?>
        </table>
        </form>
        <?php } ?>
    </section>
    <!-- SEARCH & UPDATE Section End -->
    <!-- SEARCH & DELETE Section Start -->
    <section class="section mb-4">
        <h3><strong>Search Student (Delete)</strong></h3>
        <form method="POST" class="d-flex gap-2 mb-3">
            <input type="text" name="email_delete" class="form-control" placeholder="Enter Email" required>
            <input type="text" name="name_delete" class="form-control" placeholder="Enter Name" required>
            <input type="submit" name="search_delete" value="Search" class="btn btn-primary">
        </form>

        <?php if (!empty($result_delete) && $result_delete->num_rows > 0) { ?>
        <form method="POST">
        <table class="table table-bordered">
            <tr class="table-secondary">
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Action</th>
            </tr>
            <?php while($row = $result_delete->fetch_assoc()) { ?>
            <tr>
                <td><input type="hidden" name="id" value="<?= $row['ID'] ?>"><?= $row['ID'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['Email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['City'] ?></td>
                <td>
                    <button type="submit" name="delete_student" class="btn btn-outline-danger"
                      onclick="return confirm('Are you sure you want to delete this record?');">Delete</button>
                </td>
            </tr>
            <?php } ?>
        </table>
        </form>
        <?php } ?>
    </section>
   <!-- SEARCH & DELETE Section End -->
    <!-- Previous Button Link part Start-->
    <a href="AdminDashboard.php"><button type="button" class="btn btn-outline-success"> <strong>Back To Previous Page</strong></button></a>
    <!-- Previous Button Link part End -->

    <!-- Main Class Ending -->
</main>
<!-- Starting Footer Section in Search Student Page -->
<footer class="mt-5 p-3 bg-light text-center">
    <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
</footer>
<!-- Ending Footer Section in Search Student Page -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
