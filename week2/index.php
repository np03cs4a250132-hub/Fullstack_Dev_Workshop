<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Web Development Basics",
    "description" => "Build pages with HTML, CSS and a little JavaScript.",
    "image" => "assets/images/ai-learning-student.jpg",
    "alt" => "Smiling student using a laptop with a friendly AI robot beside her",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "Databases with SQL",
    "description" => "Design tables, write queries and understand relationships.",
    "image" => "assets/images/ai-open-book.jpg",
    "alt" => "Open book with glowing AI icons rising from its pages",
    "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
  ],
  [
    "title" => "Maths for Computing",
    "description" => "Logic, sets and algebra explained with real examples.",
    "image" => "assets/images/ai-and-education.jpg",
    "alt" => "Cartoon robot with two students reading books and a maths equation on a board",
    "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
  ],
  [
    "title" => "Academic Writing",
    "description" => "Structure essays, cite sources and avoid plagiarism.",
    "image" => "assets/images/ai-in-education.webp",
    "alt" => "Illustration of a robot teacher on a computer screen with the words AI in Education",
    "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Himal Learn – Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="brand">
      <img src="assets/images/ai-open-book.jpg" alt="Himal Learn logo" class="logo">
      <div>
        <h1>Himal Learn</h1>
        <p class="tagline">Study materials, tutorials and tools for every student</p>
      </div>
    </div>
    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Watch &amp; Listen</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <div class="page">
    <main>

      <section class="hero">
        <h2>Learn at your own pace</h2>
        <p>Browse free notes, video lessons and podcasts built around what you study in college. Pick a course, open a resource, and start today.</p>
        <a class="btn" href="#courses">Browse courses</a>
      </section>

    <section id="courses">
        <h2>Featured courses</h2>
        <div class="card-row">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <p class="small"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration((int) $course["category"]["Length"]) ?></p>
            <a href="#resources">View modules</a>
          </article>
          <?php endforeach; ?>
        </div>

        <h2 class="sub-title">Beginner courses</h2>
        <div class="card-row">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
            <p class="small"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration((int) $course["category"]["Length"]) ?></p>
            <a href="#resources">View modules</a>
          </article>
          <?php endforeach; ?>
        </div>

        <h2 class="sub-title">Courses at a glance</h2>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $line): ?>
          <li><?= $line ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time">Total study time: <?= $totalWeeks ?> weeks</p>
      </section>

    <section id="resources">
        <h2>Study resources</h2>
        <div class="resource-grid">
          <article class="resource featured">
            <h3>Week-by-week study pack</h3>
            <p>A complete set of slides, exercises and quizzes for the semester. Start here if you are new.</p>
            <ul>
              <li>Lecture slides (PDF)</li>
              <li>Practice worksheets</li>
              <li>Self-check quizzes</li>
            </ul>
            <a href="#">Download the pack</a>
          </article>
          <article class="resource">
            <h3>Cheat sheets</h3>
            <p>One-page summaries for HTML tags, CSS selectors and Git commands.</p>
            <a href="#">Open cheat sheets</a>
          </article>
          <article class="resource">
            <h3>Past exam papers</h3>
            <p>Practise under time limits with previous papers.</p>
            <a href="#">View papers</a>
          </article>
          <article class="resource">
            <h3>Recommended reading</h3>
            <p>Books and articles chosen by lecturers.</p>
            <a href="#">See the list</a>
          </article>
          <article class="resource wide">
            <h3>Useful external links</h3>
            <ul>
              <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a> – the reference for web technologies</li>
              <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a> – quick tutorials and examples</li>
              <li><a href="https://github.com/" target="_blank" rel="noopener">GitHub</a> – store and share your projects</li>
            </ul>
          </article>
        </div>
      </section>

    <section id="media">
        <h2>Watch and listen</h2>
        <div class="media-row">
          <figure>
            <video controls poster="assets/images/ai-learning-student.jpg" preload="metadata">
              <source src="assets/video/intro-video.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <figcaption>Lesson 1: A short introduction video to get you started.</figcaption>
          </figure>
          <figure>
            <img src="assets/images/ai-open-book.jpg" alt="Glowing AI chip floating above an open book">
            <figcaption>The campus library is open until 8 pm on weekdays.</figcaption>
            <audio controls>
              <source src="assets/audio/study-focus-music.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <p class="small">Podcast sample: study tips for exam week.</p>
          </figure>
        </div>
      </section>

    <section id="announcements">
        <h2>Announcements</h2>
        <article class="notice">
          <h3>Workshop submissions open</h3>
          <p>Upload your Week 1 project to the student server before Friday.</p>
        </article>
        <article class="notice">
          <h3>New SQL module added</h3>
          <p>Joins and subqueries are now available in Databases with SQL.</p>
        </article>
      </section>
    </main>

    <aside class="sidebar">
      <section>
        <h2>Quick links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#resources">Download centre</a></li>
          <li><a href="#media">Video lessons</a></li>
          <li><a href="#contact">Ask a tutor</a></li>
        </ul>
      </section>
      <section>
        <h2>Study tips</h2>
        <ol>
          <li>Study in short blocks of 25 minutes.</li>
          <li>Test yourself instead of re-reading.</li>
          <li>Commit your code often.</li>
        </ol>
      </section>
      <section>
        <h2>Upcoming dates</h2>
        <ul>
          <li>Quiz 1 – Week 3</li>
          <li>Group project – Week 6</li>
          <li>Final exam – Week 12</li>
        </ul>
      </section>
    </aside>
  </div>

    <footer id="contact" class="site-footer">
    <div>
      <h2>Himal Learn</h2>
      <p>Free learning resources for students.</p>
    </div>
    <div>
      <h2>Explore</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
      </ul>
    </div>
    <div>
      <h2>Contact</h2>
      <p>Email: help@himallearn.example<br>Kathmandu, Nepal</p>
    </div>
    <p class="copy">&copy; 2026 Himal Learn. Built for Week 2 Workshop.</p>
  </footer>

</body>
</html>
