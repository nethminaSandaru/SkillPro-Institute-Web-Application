<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillPro Institute</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Starting Style Part in Home Page -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #c4f0f9ff, #f7f8f9);
            color: #020202ff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: #f9faf7;
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #070707;
            text-decoration: none;
            transition: 0.3s ease-in-out;
        }

        .logo:hover {
            transform: scale(1.1);
        }

        .logo span {
            color: #11b0f0;
        }

        .navbar {
            list-style: none;
            display: flex;
            gap: 1rem;
        }

        .navbar li {
            position: relative;
        }

        .navbar a {
            color: #121111;
            text-decoration: none;
            padding: 0.5rem;
            display: block;
        }

        .navbar .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 2.5rem;
            background-color: #fff;
            color: #000;
            min-width: 180px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .dropdown-menu li a {
            color: #000;
            padding: 0.5rem 1rem;
        }

        .dropdown-menu li a:hover {
            background-color: #f2f2f2;
        }

        footer {
            text-align: center;
            padding: 20px;
            background-color: #11b0f0;
            font-size: 1rem;
            color: #090909;
            border-top: 1px solid #ccc;
            margin-top: auto;
        }

        .content {
            display: flex;
            padding: 2rem;
            gap: 2rem;
        }

        .main {
            flex: 3;
            margin: 10px;
        }
        .main h2{
            position:center;
            
        }
        .sidebar {
            flex: 1;
            background-color: #fff;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            min-height: 100vh;
        }

        .sidebar img {
            width: 100%;
            height: 150px;
            margin-bottom: 1rem;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar li {
            margin-bottom: 0.5rem;
        }

        .sidebar a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        .slideshow {
            position: relative;
            height: 200px;
            overflow: hidden;
            background-color: #fff;
            padding: 1rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .slide.active {
            opacity: 1;
        }

        .image-slideshow {
            position: relative;
            height: 300px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .image-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease;
        }

        .image-slide.active {
            opacity: 1;
        }

        .image-slide img {
            width: 100%;
            height: 100%;
            object-fit: center;
        }

        .courses {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            cursor: pointer;
            margin-bottom: 2rem;
        }

        .course-card {
            background-color: #fff;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            flex: 1 1 200px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .course-card img {
            width: 100%;
            height: 160px;
            object-fit: center;
            margin-bottom: 1rem;
            display: block; 
            max-width: 100%; 
        }

        .search-section {
            margin-bottom: 2rem;
        }

        .search-section input {
            width: 100%;
            padding: 0.5rem;
            margin-bottom: 1rem;
        }

        .course-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .course-table th, .course-table td {
            padding: 0.5rem;
            border: 1px solid #ccc;
            text-align: left;
        }

        .instructors {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            color: #000;
        }

        .instructor-card {
            background-color: #fff;
            padding: 1rem;
            box-shadow: 0 2px 5px rgba(6, 0, 0, 0.1);
            flex: 1 1 200px;
            text-align: center;
            color: #000;
        }

        .instructor-card img {
            width: 100px;
            height: 100px;
            color: #000;
            object-fit: cover;
            margin-bottom: 1rem;
            border-radius: 50%;
        }

        .contact-section {
            background-color: #fff;
            padding: 2rem;
            color: #000;
            margin-top: 2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 1rem;
        }
    </style>
    <!-- Finishing Style in Home Page -->
</head>
<body>
  <!--Starting Header Section in Home Page  -->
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
    <!-- Ending Header Section in Home Page -->
    <!-- Starting PHP Operation -->
    <?php
    $conn = mysqli_connect("localhost", "root", "", "skillpro");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    ?>

    <section class="content">
        <div class="main">
            <h2><strong>Notice</strong></h2>
            <div class="slideshow">
                <?php
                $notice_query = "SELECT * FROM adnotice ORDER BY Date DESC";
                $notice_result = mysqli_query($conn, $notice_query);
                while ($notice_row = mysqli_fetch_assoc($notice_result)) {
                    echo '<div class="slide">';
                    echo '<p>' . htmlspecialchars($notice_row['Message']) . '</p>';
                    echo '<p>' . htmlspecialchars($notice_row['Date']) . '</p>';
                    echo '</div>';
                }
                ?>
            </div>
            <!-- Starting Image Slide show Section Part -->
            <h2><strong>Image Slideshow</strong></h2>
            <div class="image-slideshow">
                <div class="image-slide"><img src="../image/uni1.jpg?text=Image+1" alt="Image 1"></div>
                <div class="image-slide"><img src="../image/uni2.jpg?text=Image+2" alt="Image 2"></div>
                <div class="image-slide"><img src="../image/uni3.jpg?text=Image+3" alt="Image 3"></div>
                <div class="image-slide"><img src="../image/giphy.gif?text=Image+4" alt="Image 4"></div>
                <div class="image-slide"><img src="../image/giphy (1).gif?text=Image+5" alt="Image 5"></div>
            </div>
            <!-- Ending Image Slide show Section Part -->

            <!-- Starting Available Course Section Part -->
            <h2><strong>Available Courses</strong></h2>
            <div class="courses">
                <?php                                                  
                $course_query = "SELECT * FROM course";
                $course_result = mysqli_query($conn, $course_query);
                while ($course_row = mysqli_fetch_assoc($course_result)) {
                    echo '<div class="course-card">';
                    echo '<img src="../image/se1.webp?text=Course+Image" alt="Course Image">';
                    echo '<p>' . htmlspecialchars($course_row['Subject']) . '</p>';
                    echo '<p>Duration: ' . htmlspecialchars($course_row['TimeDuration']) . '</p>';
                    echo '<p>Price: ' . htmlspecialchars($course_row['price']) . '</p>';
                    echo '</div>';
                }
                ?>
            </div>
             <!-- Closing Available Course Section Part -->

             <!-- Starting Search Course Section Part -->
            <h2><strong>Search Courses</strong></h2>
            <div class="search-section">
                <input type="text" id="search-input" placeholder="Type to search">
            </div>
            <table class="course-table">
                <thead>
                    <tr>
                        <th><strong>Subject</strong></th>
                        <th><strong>UGC Approve</strong></th>
                        <th><strong>Time Duration</strong></th>
                        <th><strong>Price</strong></th>
                        <th><strog>Sponsor</strong></th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <?php
                    mysqli_data_seek($course_result, 0);
                    while ($course_row = mysqli_fetch_assoc($course_result)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($course_row['Subject']) . '</td>';
                        echo '<td>' . htmlspecialchars($course_row['ugcApprove']) . '</td>';
                        echo '<td>' . htmlspecialchars($course_row['TimeDuration']) . '</td>';
                        echo '<td>' . htmlspecialchars($course_row['price']) . '</td>';
                        echo '<td>' . htmlspecialchars($course_row['spouni']) . '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
             <!-- Finishing Available Course Section -->

             <!-- Starting OUR Instuctor List Section -->
            <h2><strong>Our Instructors</strong></h2>
            <div class="instructors">
                <?php
                $instructor_query = "SELECT * FROM instructor";
                $instructor_result = mysqli_query($conn, $instructor_query);
                while ($instructor_row = mysqli_fetch_assoc($instructor_result)) {
                    echo '<div class="instructor-card">';
                    echo '<img src="../image/alex.jpg?text=Instructor" alt="Instructor Image">';
                    echo '<p>Name: ' . htmlspecialchars($instructor_row['name'] ?? 'Alex') . '</p>';
                    echo '<p>Email: ' . htmlspecialchars($instructor_row['email'] ?? 'Alex@gmail.com') . '</p>';
                    echo '<p>Qualifications: ' . htmlspecialchars($instructor_row['qualification'] ?? 'Diploma in Information Technology (DIT) – Offered by many institutes (NIBM, ICBT, SLIIT, etc.)

Diploma in Computer Science

Diploma in Networking / Hardware

Microsoft Office Specialist (MOS)

CompTIA IT Fundamentals (ITF+)') . '</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
         <!-- Finishing OUR Instructor list section -->

         <!-- Starting  slide bar Section-->
        <div class="sidebar">
            <img src="../image/personicon.jpg" alt="Person Icon">
            <ul>
                <li><a href="studentdashborad.php"><strong>Student Dashboard</strong></a></li>
                <li><a href="Makequestion.php"><strong>Ask Question</strong></a></li>
                <li><a href="CourseReg.php"><strong>Register Course</strong></a></li>
                <li><a href="viewnotes.php"><strong>Download Notes</strong></a></li>
                <li><a href="studentlogin.php"><strong>Log out</strong></a></li>
                <div class="sidebar"><img src="../image/giphy.gif?text=Image+3" alt="Image 3"></div> 
                <div class="sidebar"><img src="../image/learn.gif?text=Image+3" alt="Image 3"></div>
                 
            </ul>
        </div>
    </section>
     <!-- Closing Slide Be Section -->

     <!-- Starting Contact us Details Section -->
    <div class="contact-section">
        <h2><strong>Contact Us Details</strong></h2>
       <strong><p><i class='bx bxs-phone'></i> Phone: +94 112 345 678</p>
                <p><i class='bx bxs-envelope'></i> Email: info@skillproinstitute.lk</p>
                <p><i class='bx bxl-whatsapp'></i> WhatsApp: +94 712 345 678</p>
                <p><i class='bx bxs-fax'></i> Fax: +94 112 345 679</p>
                <p><i class='bx bxl-facebook'></i> Facebook: SkillProInstituteSL</p>
                <p><i class='bx bxl-instagram'></i> Instagram: @skillproinstitute</p>
                <p><i class='bx bxs-map'></i> Address: 123 Vocational Road, Colombo 07, Sri Lanka</p></strong>
    </div>
    <!-- Ending Contact us Details Section -->

    <!-- Starting Footer Section in Home Page -->
    <footer>
        <p><strong>&copy;2025 SkillPro Institute. All Rights Reserved</strong></p>
    </footer>
   <!-- Closing Footer Section in Home Page -->
    <script>
        // Notice slideshow
        let noticeSlides = document.querySelectorAll('.slideshow .slide');
        if (noticeSlides.length > 0) {
            let currentNotice = 0;
            noticeSlides[currentNotice].classList.add('active');
            setInterval(() => {
                noticeSlides[currentNotice].classList.remove('active');
                currentNotice = (currentNotice + 1) % noticeSlides.length;
                noticeSlides[currentNotice].classList.add('active');
            }, 3000);
        }

        // Image slideshow
        let imageSlides = document.querySelectorAll('.image-slideshow .image-slide');
        if (imageSlides.length > 0) {
            let currentImage = 0;
            imageSlides[currentImage].classList.add('active');
            setInterval(() => {
                imageSlides[currentImage].classList.remove('active');
                currentImage = (currentImage + 1) % imageSlides.length;
                imageSlides[currentImage].classList.add('active');
            }, 3000);
        }

        // Search functionality
        let searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                let filter = this.value.toLowerCase();
                let rows = document.querySelectorAll('#table-body tr');
                rows.forEach(row => {
                    let subject = row.querySelector('td:first-child').textContent.toLowerCase();
                    row.style.display = subject.includes(filter) ? '' : 'none';
                });
            });
        }
    </script>

    <?php mysqli_close($conn); ?>
</body>
</html>