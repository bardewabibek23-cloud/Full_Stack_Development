
<?php

// Load our custom PHP functions
require_once 'functions.php';


// Store all learning resources in an array
$resources = [

    [
        "title" => "HTML",
        "description" => "Learn how to create web pages.",
        "image" => "html.png",
        "alt" => "HTML code on a computer screen",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner"
        ],
        "Length" => "4 weeks",
        "link" => "https://www.w3schools.com/html/"
    ],

    [
        "title" => "CSS",
        "description" => "Learn how to style web pages.",
        "image" => "css.png",
        "alt" => "CSS styling code",
        "category" => [
            "Name" => "Web Design",
            "Level" => "Beginner"
        ],
        "Length" => "3 weeks",
        "link" => "https://www.w3schools.com/css/"
    ],

    [
        "title" => "Python",
        "description" => "Learn basic programming.",
        "image" => "python.png",
        "alt" => "Python programming code",
        "category" => [
            "Name" => "Programming",
            "Level" => "Intermediate"
        ],
        "Length" => "6 weeks",
        "link" => "https://www.w3schools.com/python/"
    ],

    [
        "title" => "Networking",
        "description" => "Learn about computer networks.",
        "image" => "networking.png",
        "alt" => "Computer network diagram",
        "category" => [
            "Name" => "Networking",
            "Level" => "Beginner"
        ],
        "Length" => "5 weeks",
        "link" => "https://www.geeksforgeeks.org/computer-networks/"
    ]

];


// Call our custom functions
$beginnerResources = getCoursesByLevel($resources, "Beginner");

$courseSummaries = getCourseSummaries($resources);

$totalWeeks = getTotalWeeks($resources);

?>


<!DOCTYPE html>
<html>

<head>
    <title>Student Learning Resources</title>

    <link rel="stylesheet" href="style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <header>
        <h1>Student Learning Resources</h1>
        <p>Resources for students</p>
    </header>


    <nav>
        <a href="#home">Home</a>
        <a href="#resources">Resources</a>
        <a href="#subjects">Subjects</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>


    <main>

        <div class="main-content">

            <section id="home">

                <h2>Welcome</h2>

                <p>
                    Welcome to my learning website. Here students
                    can find useful websites, study materials and
                    videos to help them learn different subjects.
                </p>

                <figure>
                    <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=900&q=80"
                         alt="Students studying in a library">

                    <figcaption>Students studying in a library</figcaption>
                </figure>

            </section>


            <section id="resources">

                <h2>Learning Resources</h2>

                <div class="resource-grid">

                    <?php foreach ($resources as $resource): ?>

                        <article class="resource-card">

                            <img src="<?= htmlspecialchars($resource["image"]) ?>"
                                 alt="<?= htmlspecialchars($resource["alt"]) ?>">

                            <h3><?= htmlspecialchars($resource["title"]) ?></h3>

                            <p><?= htmlspecialchars($resource["description"]) ?></p>

                            <span><?= htmlspecialchars($resource["category"]["Name"]) ?></span>

                            <a href="<?= htmlspecialchars($resource["link"]) ?>">
                                Visit Website
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>


                <h3>Beginner Resources</h3>

                <?php foreach ($beginnerResources as $resource): ?>

                    <p>
                        <?= htmlspecialchars($resource["title"]) ?>
                        -
                        <?= htmlspecialchars($resource["category"]["Level"]) ?>
                    </p>

                <?php endforeach; ?>


                <h3>Course Summaries</h3>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>


                <h3>Total Course Duration</h3>

                <p>
                    All courses together take
                    <strong><?= formatDuration($totalWeeks) ?></strong>.
                </p>

            </section>


            <section id="subjects">

                <h2>Subjects</h2>

                <div class="subject-list">

                    <div class="subject">
                        <h3>Programming</h3>
                        <p>Basic programming and coding.</p>
                    </div>

                    <div class="subject">
                        <h3>Cybersecurity</h3>
                        <p>Computer security and protection.</p>
                    </div>

                    <div class="subject">
                        <h3>Web Development</h3>
                        <p>Creating websites using HTML and CSS.</p>
                    </div>

                </div>

            </section>


            <section id="media">

                <h2>Learning Media</h2>

                <h3>HTML Coding Tutorial</h3>

                <p>
                    This video explains how to create a website using HTML.
                </p>

                <video width="100%" controls>

                    <source src="HTML_tutorial.mp4" type="video/mp4">

                    Your browser does not support video.

                </video>


                <h3>Audio</h3>

                <p>Listen to some music while studying.</p>

                <audio controls>

                    <source src="HTML_Voiceover.wav" type="audio/wav">

                    Your browser does not support audio.

                </audio>

            </section>


            <section id="about">

                <h2>About</h2>

                <p>
                    This website is my Week 2 workshop project.
                    I created it using HTML, CSS and PHP to provide
                    useful learning resources for students.
                </p>

            </section>

        </div>


        <aside>

            <h2>Study Tips</h2>

            <ul>
                <li>Study every day.</li>
                <li>Take short breaks.</li>
                <li>Practice coding.</li>
                <li>Make notes.</li>
                <li>Ask questions.</li>
            </ul>

            <p>
                Keep learning and practicing.
            </p>

        </aside>

    </main>


    <footer>
        <p>Student Learning Resources - Week 2 Workshop</p>
    </footer>

</body>

</html>
