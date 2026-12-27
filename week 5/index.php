<?php
  require_once __DIR__ . '/session_config.php';
  require_once __DIR__ . '/functions.php';
  require_once __DIR__ . '/connect.php';

  $stmt = $pdo->prepare(
    'SELECT CourseID, CategoryID, CourseName, Description, Level,
            DurationWeeks, ImageURL, ImageFilename, ImageAlt, CourseURL
     FROM Courses
     ORDER BY CourseID DESC'
  );
  $stmt->execute();
  $courses = $stmt->fetchAll();

  $beginnerCourses = getCoursesByLevel($courses, 'Beginner');
  $courseSummaries = getCourseSummaries($courses);
  $totalWeeks = getTotalWeeks($courses);
  $successMessages = [
    'added' => 'Course added successfully.',
    'updated' => 'Course updated successfully.',
    'deleted' => 'Course deleted successfully.',
  ];
  $status = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';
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
    <a href="index.php">Home</a>
    <a href="add.php">Add Course</a>
    <a href="#subjects">Subjects</a>
    <a href="#featured">Featured</a>
    <a href="#videos">Videos</a>
    <a href="#audio">Audio</a>
    <a href="#contact">Contact</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <span class="account-welcome">Welcome, <?= h($_SESSION['username'] ?? '') ?></span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>

  <div class="container">
    <main>
      <?php if (isset($successMessages[$status])): ?>
        <p class="success" role="status"><?= h($successMessages[$status]) ?></p>
      <?php endif; ?>

      <section id="subjects">
        <h2>Subjects</h2>
        <div class="cards">
          <?php if (!$courses): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($courses as $course): ?>
          <article class="card">
            <?php $imageSource = courseImageSource($course); ?>
            <?php if ($imageSource !== null): ?>
              <img src="<?= h($imageSource) ?>" alt="<?= h($course['ImageAlt'] ?? '') ?>">
            <?php endif; ?>
            <div class="card-body">
              <h3><?= h($course['CourseName']) ?></h3>
              <p><?= h($course['Description'] ?? '') ?></p>
              <p class="course-meta"><?= h($course['Level']) ?> · <?= h(formatDuration($course['DurationWeeks'])) ?></p>
              <div class="course-actions">
                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php if (!$beginnerCourses && $courses): ?>
            <p>No beginner courses found.</p>
          <?php endif; ?>
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <?php $imageSource = courseImageSource($course); ?>
            <?php if ($imageSource !== null): ?>
              <img src="<?= h($imageSource) ?>" alt="<?= h($course['ImageAlt'] ?? '') ?>">
            <?php endif; ?>
            <div class="card-body">
              <h3><?= h($course['CourseName']) ?></h3>
              <p><?= h($course['Description'] ?? '') ?></p>
              <p class="course-meta"><?= h($course['Level']) ?> · <?= h(formatDuration($course['DurationWeeks'])) ?></p>
              <div class="course-actions">
                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= h($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= h(formatDuration($totalWeeks)) ?></p>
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