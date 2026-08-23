<?php
// Copy Code
require_once 'config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $err = 'Email and password required.';
    } else {
        $sha = sha1($password);
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND password_sha1 = ?");
        $stmt->execute([$email, $sha]);
        $user = $stmt->fetch();
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
            exit;
        } else {
            $err = 'Invalid credentials.';
        }
    }
}

$page_title = 'Login';
include 'title.php';
?>

<div class="max-w-md mx-auto bg-gray-800 rounded-lg p-6 shadow-lg mt-8">
  <h2 class="text-2xl font-semibold mb-4">Login</h2>

  <?php if ($err): ?>
    <div class="bg-red-700 text-white p-2 rounded mb-4"><?php echo htmlspecialchars($err); ?></div>
  <?php endif; ?>

  <form method="POST" class="space-y-4">
    <div>
      <label class="block text-sm text-gray-300 mb-1">Email</label>
      <input name="email" type="email" required class="w-full p-2 rounded bg-gray-900 border border-gray-700" />
    </div>
    <div>
      <label class="block text-sm text-gray-300 mb-1">Password</label>
      <div class="relative">
        <input id="password" name="password" type="password" required class="w-full p-2 pr-24 rounded bg-gray-900 border border-gray-700" />
        <button id="togglePassword" type="button" class="absolute right-1 top-1 text-xs px-3 py-1 bg-gray-700 rounded">Show</button>
      </div>
    </div>
    <div class="flex items-center justify-between">
      <button type="submit" class="px-4 py-2 bg-indigo-600 rounded hover:bg-indigo-500">Login</button>
      <a href="registration.php" class="text-sm text-gray-300 underline">Register</a>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
