<?php
// Copy Code
// title.php - Navbar partial
// expects $page_title variable optionally
if (!isset($page_title)) $page_title = 'Cleaning App';
?>
<!doctype html>
<html lang="en" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">
  <nav class="bg-gray-800/60 backdrop-blur sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <div class="flex items-center space-x-3">
        <div class="text-xl font-semibold">Smart Solar Panel Cleaner</div>
        <div class="text-sm text-gray-400"><?php echo htmlspecialchars($page_title); ?></div>
      </div>
      <div class="flex items-center space-x-3">
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="text-sm text-gray-300">Hello, <?php echo htmlspecialchars(current_user_name($pdo)); ?></span>
          <a href="logout.php" class="px-3 py-1 bg-red-600 hover:bg-red-500 rounded text-sm">Logout</a>
        <?php else: ?>
          <a href="index.php" class="px-3 py-1 bg-indigo-600 hover:bg-indigo-500 rounded text-sm">Login</a>
          <a href="registration.php" class="px-3 py-1 border border-gray-700 rounded text-sm">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto p-4">
