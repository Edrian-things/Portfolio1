<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles2.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class = "navbar">
        <div class="logo">Portfolio.</div>
            <div class="navbar-links">
                <a href="index.php">Home</a>
                <a href="About.php" class="active"> About</a>
                <a href="Skills.php">Skills</a>
                <a href="Project.php">Project</a>
            </div>
    </div>

    <div class = page-content>
        <div class="page-header">
            <?php
                echo "<h1>About Me</h1>";
                echo "<p>Get to know more about who I am</p>";
            ?>
        </div>    
    

        <div class="about-content">
            <div class = text-content>
                <?php
                    echo "<h2>Full Stack Developer</h2>";
                    echo "<p>As a Full Stack Developer, <br> I specialize in both front-end and back-end development
                    </p>";
                ?>
            </div>    
        </div>    

        <div class="main-image">
            <div class="image-container">
                <div class="frame"></div>
                <img src="Ian.jpg" alt="Edrian Badoy" class="profile-image">
            </div>
        </div>

        <div class="info-content">
            <div class="info-box"> 
                <?php
                    echo "<h3>Personal Details</h3>";
                ?>
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value">Edrian Badoy</span>
                    <span class="info-label">Location:</span>                               
                    <span class="info-value">Philippines</span>
                </div>
            </div>

            <div class="info-box">
                <?php
                    echo "<h3>Education Information</h3>";
                ?>
                <div class="info-item">
                    <span class="info-label">Degree:</span>
                    <span class="info-value">Computer Science</span>
                    <span class="info-label">University:</span>
                    <span class="info-value">Systems Technology Institute(STI)</span>
                </div>    
            </div>    
        </div>
    </div>    
</body>
</html>