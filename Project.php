<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Project.css">
</head>
<body>
    <div class = "navbar">
        <div class="logo">Portfolio.</div>
            <div class="navbar-links">
                <a href="index.php">Home</a>
                <a href="About.php"> About</a>
                <a href="Skills.php">Skills</a>
                <a href="Project.php"class="active">Project</a>
            </div>
    </div>

    <div class = page-content>
        <div class="page-header">
                <?php
                    echo "<h1>My Projects</h1>";
                    echo "<p>Take a look at some of the projects I've worked on</p>";
                ?>
        </div>
        <div class="project-content">
            <div class="project-item">
                <div>
                    <img src="DatingSite.png" alt="Project 1" class="project-image">
                </div>
                <div class="project-content">
                    <h3 class=project-title>Ask for a date Website</h3>
                    <?php
                        echo "<p>This project showcases my skills in web development, focusing on responsive design and user experience.</p>";
                    ?>
                    <div class="project-tools">
                        <span class="tool">HTML</span>
                        <span class="tool">CSS</span>
                        <span class="tool">JavaScript</span> 
                    </div>
                </div>
            </div>

            <div class="project-item">
                <div>
                    <img src="Kiosk.png" alt="Project 2" class="project-image">
                </div>
                <div class="project-content">
                    <h3 class=project-title>Kiosk System</h3>
                    <?php
                        echo "<p>This project showcases my skills in C# programming, focusing on responsive design and user experience.</p>";
                    ?>
                    <div class="project-tools">
                        <span class="tool">C#</span>
                        <span class="tool">.Net</span>
                    </div>
                </div>
            </div>

            <div class="project-item">
                <div>
                    <img src="Library.jpg" alt="Project 3" class="project-image" >
                </div>
                <div class="project-content">
                    <h3 class=project-title>Library Simulation System</h3>
                    <?php
                        echo "<p>This project showcases my skills in Java, focusing on simulating a library system.</p>";
                    ?>
                    <div class="project-tools">
                        <span class="tool">Java</span> 
                    </div>
                </div>
            </div>

            <div class="project-item">
                <div>
                    <img src="Forex-bot.jpg" alt="Project 4" class="project-image">
                </div>
                <div class="project-content">
                    <h3 class=project-title>Forex Bot</h3>
                    <?php
                        echo "<p>This project showcases my skills in python, focusing on integrating a simple trading bot</p>";
                    ?>
                    <div class="project-tools">
                        <span class="tool">Python</span>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</body>
</html>