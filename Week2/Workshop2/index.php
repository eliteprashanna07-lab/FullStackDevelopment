<?php
require_once 'functions.php';
$Courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, and JavaScript to create modern and responsive websites.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80",
        "alt" => "Computer screen showing programming code",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Mathematics",
        "description" => "Improve your logical thinking, problem-solving skills, and understanding of mathematical concepts.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=800&q=80",
        "alt" => "Mathematical calculations and formulas",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Computer Science",
        "description" => "Explore computer systems, algorithms, programming, and modern technology.",
        "image" => "https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80",
        "alt" => "Digital technology and computer network connections",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];
$beginnerCourses = getCoursesByLevel($Courses, "Beginner");
$courseSummaries = getCourseSummaries($Courses);
$totalWeeks = getTotalWeeks($Courses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learnify - Learning Platform</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <header>
        <h1>Learnify</h1>
        <nav>
            <a href="#home">Home</a> |
            <a href="#courses">Courses</a> |
            <a href="#about">About</a> |
            <a href="#media">Learning Media</a> |
            <a href="#resources">Resources</a>
        </nav>
    </header>
    <hr>
    <section id="home">
        <h2>Learn New Skills. Build Your Future.</h2>
        <p>
            Welcome to Learnify, your online learning platform.
            Explore new subjects, develop valuable skills, and
            learn at your own pace from anywhere.
        </p>
        <a href="#courses">Explore Courses</a>
        <figure>
            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80"
                 alt="Student learning online using a laptop at a desk"
                 width="500">
            <figcaption>
                Learning new skills opens the door to new opportunities.
            </figcaption>
        </figure>
    </section>
    <hr>
    <section id="courses">
        <h2>Popular Courses</h2>
        <p>Discover subjects and start learning something new.</p>
        <?php foreach ($Courses as $course) { ?>
            <article>
                <h3><?php echo $course["title"]; ?></h3>
                <img src="<?php echo $course["image"]; ?>"
                     alt="<?php echo $course["alt"]; ?>"
                     width="350">
                <p>
                    <?php echo $course["description"]; ?>
                </p>

                <p>
                    Level: <?php echo $course["category"]["Level"]; ?>
                </p>

                <p>
                    Duration: <?php echo formatDuration((int)$course["category"]["Length"]); ?>
                </p>

            </article>
        <?php } ?>
        <hr>
        <h2>Beginner Courses</h2>
        <?php foreach ($beginnerCourses as $course) { ?>
            <article>
                <h3><?php echo $course["title"]; ?></h3>

                <img src="<?php echo $course["image"]; ?>"
                     alt="<?php echo $course["alt"]; ?>"
                     width="350">

                <p>
                    <?php echo $course["description"]; ?>
                </p>

                <p>
                    Level: <?php echo $course["category"]["Level"]; ?>
                </p>

                <p>
                    Duration: <?php echo formatDuration((int)$course["category"]["Length"]); ?>
                </p>
            </article>
        <?php } ?>
        <hr>
        <h2>Course at a Glance</h2>
        <ul>
            <?php foreach ($courseSummaries as $summary) { ?>
                <li><?php echo $summary; ?></li>
            <?php } ?>
        </ul>
        <p>
            Total study time: <?php echo $totalWeeks; ?> weeks
        </p>
    </section>
    <hr>
    <section id="about">
        <h2>About Learnify</h2>
        <p>Education made simple, accessible, and enjoyable.</p>
        <figure>
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80"
                 alt="Students collaborating together on a learning project"
                 width="500">
            <figcaption>
                Learning and collaboration help us grow together.
            </figcaption>
        </figure>
        <h3>Our Mission</h3>
        <p>
            Our mission is to make learning accessible to everyone.
            We believe that education is the key to personal growth
            and a better future.
        </p>

        <p>Learnify helps learners:</p>

        <ul>
            <li>Develop new knowledge and skills.</li>
            <li>Learn at their own pace.</li>
            <li>Explore different subjects.</li>
            <li>Access useful educational resources.</li>
            <li>Build confidence through learning.</li>
        </ul>

    </section>

    <hr>

    <section id="media">

        <h2>Learning Media</h2>

        <p>Learn through videos and audio lessons.</p>

        <h3>Video Lesson</h3>

        <p>Watch a sample video lesson below.</p>

        <video controls width="500">

            <source src="videoplayback.mp4" type="video/mp4">

            Your browser does not support the video element.

        </video>

        <h3>Audio Learning</h3>

        <p>Listen to an audio sample for an audio-based learning experience.</p>

        <audio controls>

            <source src="JoPani.mp3" type="audio/mpeg">

            Your browser does not support the audio element.

        </audio>

    </section>

    <hr>

    <section id="resources">

        <h2>Learning Resources</h2>

        <p>Helpful websites to continue your learning journey.</p>

        <ul>

            <li>
                <a href="https://www.w3schools.com/" target="_blank">
                    W3Schools
                </a>
                - Learn HTML, CSS, JavaScript, and other technologies.
            </li>

            <li>
                <a href="https://developer.mozilla.org/" target="_blank">
                    MDN Web Docs
                </a>
                - Explore web development tutorials and documentation.
            </li>

            <li>
                <a href="https://www.khanacademy.org/" target="_blank">
                    Khan Academy
                </a>
                - Learn mathematics, science, and other subjects.
            </li>

            <li>
                <a href="https://www.freecodecamp.org/" target="_blank">
                    freeCodeCamp
                </a>
                - Practice coding and web development.
            </li>

        </ul>

    </section>

    <hr>

    <footer>

        <p>&copy; 2
        026 Learnify Learning Platform</p>

        <p>Learn today. Grow tomorrow.</p>

    </footer>

</body>

</html>


