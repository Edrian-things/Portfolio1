<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="Skills.css">
</head>
<body>
        <div class = "navbar">
            <div class="logo">Portfolio.</div>
            <div class="navbar-links">
                <a href="index.php">Home</a>
                <a href="About.php"> About</a>
                <a href="Skills.php"class="active">Skills</a>
                <a href="Project.php">Project</a>
            </div>
        </div>

    <div class = page-content>
        <div class="page-header">
                <?php
                    echo "<h1>My Skills</h1>";
                    echo "<p>Here are the technologies and tools I work to bring ideas to life</p>";
                ?>
        </div>

        <div class= "Skills-content">
            <div class="Skills-category">
                    <?php
                        echo "<h3>Front-End Development</h3>";
                    ?>
                <div class="skills-list">
                    <div class="skill-item">
                        <div class="skill-name">   
                            <span>HTML</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-name">   
                            <span>React.js</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-name">
                            <span>CSS</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 100%"></div>
                        </div>
                    </div> 
                        <div class="skill-item">
                            <div class="skill-name">
                                <span>JavaScript</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 100%"></div>      
                            </div>
                        </div>    
                </div>
            </div>

            <div class="Skills-category">
                    <?php
                    echo "<h3>Back-end Development</h3>";
                    ?>
                <div class="skills-list">
                    <div class="skill-item">
                        <div class="skill-name">   
                            <span>Java</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-name">   
                            <span>C#</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-name">   
                            <span>.Net</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="skill-item">    
                        <div class="skill-name">
                            <span>Python</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="skill-item">
                        <div class="skill-name">
                            <span>PHP</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" style="width: 100%"></div> 
                        </div>         
                    </div>
              </div>           
            </div>
        </div>
        
        <div class="tools-category"> 
                <?php 
                    echo "<h2>Tools and Technologies</h2>";
                ?>
            <div class="tools-grid">
                <div class="tool-item">
                    <div class="tool-icon"><i class="fa-brands fa-github"></i></div>
                    <div class="tool-name">GitHub</div>
                </div>
                <div class="tool-item">
                    <div class="tool-icon"><i class="fa-solid fa-laptop-code"></i></div>
                    <div class="tool-name">Vs Code</div>
                </div>
                <div class="tool-item">
                    <div class="tool-icon"><i class="fa-brands fa-git"></i></div>
                    <div class="tool-name">Git</div>
            </div>
        </div>
    </div>
</body>
</html>