<?php

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, CourseName, ImageFilename FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    http_response_code(404);
    exit('Course not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
    $pdo->beginTransaction();

    $lock = $pdo->prepare('SELECT ImageFilename FROM Courses WHERE CourseID = :id FOR UPDATE');
    $lock->execute(['id' => $id]);
    $courseToDelete = $lock->fetch();
    if (!$courseToDelete) {
      $pdo->rollBack();
      http_response_code(404);
      exit('Course not found.');
    }

    $deleteEnrollments = $pdo->prepare('DELETE FROM Enrollments WHERE CourseID = :id');
    $deleteEnrollments->execute(['id' => $id]);

    $deleteResources = $pdo->prepare('DELETE FROM Resources WHERE CourseID = :id');
    $deleteResources->execute(['id' => $id]);

        $delete = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $delete->execute(['id' => $id]);

    $pdo->commit();
    deleteCourseImage($courseToDelete['ImageFilename'] ?? null);
        header('Location: index.php?status=deleted');
        exit;
    } catch (PDOException $e) {
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }
        error_log($e->getMessage());
    $error = 'This course and its linked records could not be deleted. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Delete Course | StudyHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>StudyHub</h1>
    <p>Free learning resources for students</p>
  </header>
  <nav>
    <a href="index.php">Home</a>
    <a href="index.php#subjects">Subjects</a>
    <a href="index.php#featured">Featured</a>
    <a href="index.php#videos">Videos</a>
    <a href="index.php#audio">Audio</a>
    <a href="add.php">Add Course</a>
  </nav>
  <div class="container">
    <main>
      <section class="confirmation-panel">
        <h2>Delete Course</h2>
        <?php if ($error !== ''): ?>
          <p class="error" role="alert"><?= h($error) ?></p>
        <?php endif; ?>
        <p>Are you sure you want to delete this course? Its linked resources and enrollments will also be deleted.</p>
        <p><strong><?= h($course['CourseName']) ?></strong></p>
        <form method="post" class="form-actions">
          <button type="submit" class="danger-button">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>
    <aside>
      <h2>Quick links</h2>
      <ul>
        <li><a href="index.php#subjects">All subjects</a></li>
        <li><a href="index.php#featured">Study tips</a></li>
        <li><a href="index.php#videos">Video lessons</a></li>
        <li><a href="index.php#audio">Audio lessons</a></li>
      </ul>
    </aside>
  </div>
  <footer id="contact"><p>© 2026 StudyHub. Contact: help@studyhub.example</p></footer>
</body>
</html>
