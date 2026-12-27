<?php

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

$categoryStmt = $pdo->prepare('SELECT CategoryID, CategoryName FROM Categories ORDER BY CategoryName');
$categoryStmt->execute();
$categories = $categoryStmt->fetchAll();
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$errors = [];
$form = [
    'CourseName' => '',
    'CategoryID' => $categories[0]['CategoryID'] ?? '',
    'Description' => '',
    'Level' => 'Beginner',
    'DurationWeeks' => '',
    'ImageAlt' => '',
    'CourseURL' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $field => $default) {
        $form[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if ($form['CourseName'] === '' || mb_strlen($form['CourseName']) > 150) {
        $errors[] = 'Course name is required and must be 150 characters or fewer.';
    }

    $categoryId = filter_var($form['CategoryID'], FILTER_VALIDATE_INT);
    $categoryIds = array_map('intval', array_column($categories, 'CategoryID'));
    if ($categoryId === false || !in_array($categoryId, $categoryIds, true)) {
        $errors[] = 'Choose a valid category.';
    }

    if (!in_array($form['Level'], $levels, true)) {
        $errors[] = 'Choose a valid course level.';
    }

    $durationWeeks = filter_var($form['DurationWeeks'], FILTER_VALIDATE_INT);
    if ($durationWeeks === false || $durationWeeks < 1) {
        $errors[] = 'Duration must be a whole number greater than zero.';
    }

    if (mb_strlen($form['Level']) > 30) {
        $errors[] = 'Course level must be 30 characters or fewer.';
    }
    if (mb_strlen($form['ImageAlt']) > 255) {
        $errors[] = 'Image alt text must be 255 characters or fewer.';
    }
    if (mb_strlen($form['CourseURL']) > 500) {
        $errors[] = 'Course URL must be 500 characters or fewer.';
    }

    if ($form['CourseURL'] !== '' && $form['CourseURL'] !== '#') {
      $urlParts = parse_url($form['CourseURL']);
      $scheme = strtolower($urlParts['scheme'] ?? '');
      if (filter_var($form['CourseURL'], FILTER_VALIDATE_URL) === false
        || !in_array($scheme, ['http', 'https'], true)) {
        $errors[] = 'Course URL must be an HTTP or HTTPS URL.';
      }
    }

    if (!$categories) {
        $errors[] = 'A category must exist before a course can be added.';
    }

    $imageFilename = null;
    if (!$errors) {
        try {
            $imageFilename = storeCourseImage($_FILES['course_image'] ?? []);
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                    (CategoryID, CourseName, Description, Level, DurationWeeks,
                     ImageURL, ImageFilename, ImageAlt, CourseURL)
                 VALUES
                    (:category_id, :course_name, :description, :level, :duration_weeks,
                     NULL, :image_filename, :image_alt, :course_url)'
            );
            $stmt->execute([
                'category_id' => $categoryId,
                'course_name' => $form['CourseName'],
                'description' => $form['Description'] === '' ? null : $form['Description'],
                'level' => $form['Level'],
                'duration_weeks' => $durationWeeks,
                'image_filename' => $imageFilename,
                'image_alt' => $form['ImageAlt'] === '' ? null : $form['ImageAlt'],
                'course_url' => $form['CourseURL'] === '' ? null : $form['CourseURL'],
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            deleteCourseImage($imageFilename);
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }

    if (!$errors) {
        header('Location: index.php?status=added');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Course | StudyHub</title>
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
    <a href="add.php" aria-current="page">Add Course</a>
    <span class="account-welcome">Welcome, <?= h($_SESSION['username'] ?? '') ?></span>
    <a href="logout.php">Logout</a>
  </nav>
  <div class="container">
    <main>
      <section class="form-panel">
        <h2>Add Course</h2>
        <?php if ($errors): ?>
          <ul class="errors" role="alert">
            <?php foreach ($errors as $error): ?>
              <li><?= h($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="course-form">
          <label for="CourseName">Course name</label>
          <input type="text" id="CourseName" name="CourseName" maxlength="150" required value="<?= h($form['CourseName']) ?>">

          <label for="CategoryID">Category</label>
          <select id="CategoryID" name="CategoryID" required>
            <option value="">Choose a category</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= (int) $category['CategoryID'] ?>" <?= (string) $form['CategoryID'] === (string) $category['CategoryID'] ? 'selected' : '' ?>><?= h($category['CategoryName']) ?></option>
            <?php endforeach; ?>
          </select>

          <label for="Description">Description</label>
          <textarea id="Description" name="Description" rows="4"><?= h($form['Description']) ?></textarea>

          <label for="Level">Level</label>
          <select id="Level" name="Level" required>
            <?php foreach ($levels as $level): ?>
              <option value="<?= h($level) ?>" <?= $form['Level'] === $level ? 'selected' : '' ?>><?= h($level) ?></option>
            <?php endforeach; ?>
          </select>

          <label for="DurationWeeks">Duration (weeks)</label>
          <input type="number" id="DurationWeeks" name="DurationWeeks" min="1" step="1" required value="<?= h($form['DurationWeeks']) ?>">

          <label for="course_image">Course image (optional, JPG/PNG/GIF/WebP, max 2 MB)</label>
          <input type="file" id="course_image" name="course_image" accept="image/jpeg,image/png,image/gif,image/webp">

          <label for="ImageAlt">Image alt text (optional)</label>
          <input type="text" id="ImageAlt" name="ImageAlt" maxlength="255" value="<?= h($form['ImageAlt']) ?>">

          <label for="CourseURL">Course URL (optional)</label>
          <input type="text" id="CourseURL" name="CourseURL" maxlength="500" value="<?= h($form['CourseURL']) ?>" placeholder="https://… or #">

          <div class="form-actions">
            <button type="submit">Add Course</button>
            <a href="index.php">Cancel</a>
          </div>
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
