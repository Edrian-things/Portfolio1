<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edrian Badoy - <?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    
<div class = "navbar">
    <div class="logo">Portfolio.</div>
        <div class="navbar-links">
            <a href="index.php" class="active">Home</a>
            <a href="About.php"> About</a>
            <a href="Skills.php">Skills</a>
            <a href="Project.php">Project</a>
        </div>
</div>
<section class = "main-section">
    <div class="main-content">
        <?php
            echo "<h2>Hello, I am</h2>";
            echo "<h1>Edrian Badoy</h1>";
            echo "<h3>And I'm a <span class='highlight'>Full Stack Developer</span></h3>";
            echo "<p> Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>"
        ?>

        <div class="main-image">
            <div class="image-container">
                <div class="frame"></div>
                <img src="Ian.jpg" alt="Edrian Badoy" class="profile-image">
            </div>
        </div>

        <div class="social-links">
            <a href="https://www.facebook.com/edrian.badoy" class="social-icon"><i class="fa-brands fa-facebook"></i></a>
            <a href="https://x.com/infi3969"class="social-icon"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.instagram.com/ianedr12/" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://www.linkedin.com/in/edrian-badoy-4b5113294/" class="social-icon"><i class="fa-brands fa-linkedin"></i></a>
            <a href="https://github.com/Edrian-things" class="social-icon"><i class="fa-brands fa-github"></i></a>
        </div>
    </div>
</section>
</body>
</html>