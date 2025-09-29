<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
    <link rel="stylesheet" href="../css/welcome.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<body>
    <!-- Starting in Header Section Welcome Page-->
    <header>
        <a href="welcome.php" class="logo">SkillPro <span>INSTITUTE</span></a>
        <div class='bx bx-menu' id="menu-icon"></div>
    </header>
    <!-- Closing Header Section Welcome Page -->
    <!-- Welcome Section -->
    <section class="home" id="home">
        <div class="home-content">
            
            <h1><strong>Smart learning Smarter Living</strong></h1>
            <h3><span class="multiple-text">Your One-Stop Destination for All Things Build Your Future life</span></h3>
            <p><strong>SkillPro Institute is a leading vocational training provider in Sri Lanka, registered under the Tertiary and Vocational Education Commission (TVEC). With branches in Colombo, Kandy, and Matara, the institute is dedicated to empowering youth and adults through high-quality, job-oriented courses in ICT, Engineering, Hospitality, and other technical fields. To maintain academic excellence, all students are required to follow institute guidelines: respect instructors and peers, attend classes regularly, use online resources responsibly, and uphold integrity in assignments and examinations. By agreeing to these rules and regulations, you acknowledge your commitment to discipline, professionalism, and continuous learning at SkillPro Institute.</strong></p>
            
            <!-- Checkbox -->
            <div class="checkbox-container">
                <input type="checkbox" id="agreeCheckbox">
                <label for="agreeCheckbox"><strong>I agree to the terms and want to continue<strong></label>
            </div>

            <!-- Button -->
            <a href="studentlogin.php" class="btn" id="continueBtn"><strong>CLICK TO HEAR</strong></a>
        </div>

        <!-- Image -->
        <div class="welcom-img">
            <img src="../image/logo.jpg" alt="Welcome image">
        </div>
    </section>

    <!-- Starting in Footer Section Welcome Page -->
    <footer>
        <p>&copy;2025 SkillPro Institute. All Rights Reserved</p>
    </footer>
   <!-- Ending in Footer Section Welcome Page -->
    <!-- Starting JS for Checkbox Validation -->
    <script>
        const checkbox = document.getElementById('agreeCheckbox');
        const button = document.getElementById('continueBtn');

        button.addEventListener('click', function(e) {
            if (!checkbox.checked) {
                e.preventDefault();
                alert("Please check the box before continuing.");
            }
        });
    </script>
    <!-- Ending JS for Checkbox Validation -->
</body>
</html>
