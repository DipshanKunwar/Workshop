<?php

function h($value): string {
  return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function courseImageSource(array $course): ?string {
  $filename = $course['ImageFilename'] ?? '';
  if (is_string($filename) && preg_match('/\A[a-f0-9]{32}\.(jpg|png|gif|webp)\z/i', $filename)) {
    return 'uploads/' . rawurlencode($filename);
  }

  $url = $course['ImageURL'] ?? '';
  if (is_string($url) && filter_var($url, FILTER_VALIDATE_URL)) {
    $scheme = strtolower(parse_url($url, PHP_URL_SCHEME) ?? '');
    if (in_array($scheme, ['http', 'https'], true)) {
      return $url;
    }
  }

  return null;
}

function storeCourseImage(array $upload): ?string {
  $error = (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE);
  if ($error === UPLOAD_ERR_NO_FILE) {
    return null;
  }
  if ($error !== UPLOAD_ERR_OK) {
    throw new RuntimeException('The image could not be uploaded. Check its size and try again.');
  }

  $temporaryPath = $upload['tmp_name'] ?? '';
  if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
    throw new RuntimeException('The image upload was not valid. Please try again.');
  }

  $maximumBytes = 2 * 1024 * 1024;
  $actualSize = filesize($temporaryPath);
  if ($actualSize === false || $actualSize > $maximumBytes) {
    throw new RuntimeException('Choose an image no larger than 2 MB.');
  }

  $allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp',
  ];
  $fileInfo = new finfo(FILEINFO_MIME_TYPE);
  $mimeType = $fileInfo->file($temporaryPath);
  if (!is_string($mimeType) || !isset($allowedTypes[$mimeType])) {
    throw new RuntimeException('Upload a JPG, PNG, GIF, or WebP image.');
  }

  $uploadDirectory = __DIR__ . '/uploads';
  if (!is_dir($uploadDirectory)
      && !mkdir($uploadDirectory, 0755, true)
      && !is_dir($uploadDirectory)) {
    throw new RuntimeException('The upload folder is unavailable. Please try again later.');
  }

  $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
  if (!move_uploaded_file($temporaryPath, $uploadDirectory . '/' . $filename)) {
    throw new RuntimeException('The image could not be saved. Check the upload folder permissions.');
  }

  return $filename;
}

function deleteCourseImage(?string $filename): void {
  if ($filename === null
      || !preg_match('/\A[a-f0-9]{32}\.(jpg|png|gif|webp)\z/i', $filename)) {
    return;
  }

  $path = __DIR__ . '/uploads/' . $filename;
  if (is_file($path) && !@unlink($path)) {
    error_log('Could not remove course image file: ' . $path);
  }
}

function formatDuration($weeks): string {
  $weeks = (int) $weeks;
  return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

function getCoursesByLevel(array $courses, string $level): array {
  return array_filter(
    $courses,
    fn($course) => ($course['Level'] ?? '') === $level
  );
}

function getCourseSummaries(array $courses): array {
  return array_map(
    fn($course) => ($course['CourseName'] ?? '') . ': '
      . ($course['Description'] ?? '') . ' ('
      . formatDuration($course['DurationWeeks'] ?? 0) . ')',
    $courses
  );
}

function getTotalWeeks(array $courses): int {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) ($course['DurationWeeks'] ?? 0),
    0
  );
}
