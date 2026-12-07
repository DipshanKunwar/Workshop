<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Mathematics",
      "description" => "Algebra, geometry and statistics with worked examples.",
      "image" => "https://picsum.photos/seed/math/400/250",
      "alt" => "Mathematics notes",
      "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title" => "Science",
      "description" => "Physics, chemistry and biology explained simply.",
      "image" => "https://picsum.photos/seed/science/400/250",
      "alt" => "Science experiments",
      "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
      "title" => "Computer Science",
      "description" => "Learn HTML, CSS and programming basics.",
      "image" => "https://picsum.photos/seed/code/400/250",
      "alt" => "Computer programming",
      "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>StudyHub – Student Learning Resources</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>StudyHub</h1>
    <p>Free learning resources for students</p>
  </header>

  <nav>
    <a href="#subjects">Subjects</a>
    <a href="#featured">Featured</a>
    <a href="#videos">Videos</a>
    <a href="#audio">Audio</a>
    <a href="#contact">Contact</a>
  </nav>

  <div class="container">
    <main>

      <section id="subjects">
        <h2>Subjects</h2>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="featured">
        <h2>Featured lesson</h2>
        <article>
          <h3>How to take better notes</h3>
          <p>Write short headings, use your own words, and review your notes within 24 hours to remember more.</p>
          <figure>
            <img src="https://picsum.photos/seed/notes/600/300" alt="Student writing notes">
            <figcaption>Good notes make revision easier.</figcaption>
          </figure>
        </article>
      </section>

      <section id="videos">
        <h2>Videos</h2>
        <div class="cards">
          <article class="card">
            <video controls preload="metadata" poster="https://picsum.photos/seed/video1/400/250">
              <source src="https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4" type="video/mp4">
              <source src="https://upload.wikimedia.org/wikipedia/commons/transcoded/c/c0/Big_Buck_Bunny_4K.webm/Big_Buck_Bunny_4K.webm.480p.vp9.webm" type="video/webm">
              Your browser does not support the video tag.
            </video>
            <div class="card-body">
              <h3>Solving equations</h3>
              <p>12 minutes</p>
            </div>
          </article>
        </div>
      </section>

      <section id="audio">
        <h2>Audio lessons</h2>
        <div class="audio-list">
          <article class="audio-item">
            <h3>Memory techniques</h3>
            <p>A 6-minute guide to remembering facts for exams.</p>
            <audio controls preload="metadata">
              <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
              <source src="https://upload.wikimedia.org/wikipedia/commons/c/c8/Example.ogg" type="audio/ogg">
              Your browser does not support the audio element.
            </audio>
          </article>
        </div>
      </section>

    </main>

    <aside>
      <h2>Quick links</h2>
      <ul>
        <li><a href="#subjects">All subjects</a></li>
        <li><a href="#featured">Study tips</a></li>
        <li><a href="#videos">Video lessons</a></li>
        <li><a href="#audio">Audio lessons</a></li>
      </ul>
      <h2>Upcoming</h2>
      <p>Mock exams start on 5 December.</p>
    </aside>
  </div>

  <footer id="contact">
    <p>© 2026 StudyHub. Contact: help@studyhub.example</p>
  </footer>

</body>
</html>