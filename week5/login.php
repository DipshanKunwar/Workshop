<?php

require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $findUser = $pdo->prepare(
        'SELECT id, username, password FROM users WHERE username = :username'
    );
    $findUser->execute(['username' => $username]);
    $user = $findUser->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | StudyHub</title>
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
    <a href="index.php#subjects">Subjects</a>
    <a href="index.php#featured">Featured</a>
    <a href="index.php#videos">Videos</a>
    <a href="index.php#audio">Audio</a>
    <a href="index.php#contact">Contact</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <span class="account-welcome">Welcome, <?= h($_SESSION['username'] ?? '') ?></span>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Register</a>
      <a href="login.php" aria-current="page">Login</a>
    <?php endif; ?>
  </nav>
  <div class="container">
    <main>
      <section class="form-panel account-panel">
        <h2>Login</h2>
        <?php if ($error !== ''): ?>
          <p class="error" role="alert"><?= h($error) ?></p>
        <?php endif; ?>
        <form method="post" class="account-form">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" required value="<?= h($username) ?>" autocomplete="username">

          <label for="password">Password</label>
          <input type="password" id="password" name="password" required autocomplete="current-password">

          <button type="submit">Login</button>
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