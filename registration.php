<?php
// Copy Code
require_once 'config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$err = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $err = 'All fields are required.';
    } else {
        // check exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $err = 'Email already registered.';
        } else {
            $sha = sha1($password);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_sha1) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $sha]);
            $success = 'Registration successful. You can login now.';
        }
    }
}

$page_title = 'Register';
include 'title.php';
?>

<div class="max-w-md mx-auto bg-gray-800 rounded-lg p-6 shadow-lg mt-8">
  <h2 class="text-2xl font-semibold mb-4">Register</h2>

  <?php if ($err): ?>
    <div class="bg-red-700 text-white p-2 rounded mb-4"><?php echo htmlspecialchars($err); ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="bg-green-700 text-white p-2 rounded mb-4"><?php echo htmlspecialchars($success); ?></div>
  <?php endif; ?>

  <form method="POST" class="space-y-4">
    <div>
      <label class="block text-sm text-gray-300 mb-1">Name</label>
      <input name="name" type="text" required class="w-full p-2 rounded bg-gray-900 border border-gray-700" />
    </div>
    <div>
      <label class="block text-sm text-gray-300 mb-1">Email</label>
      <input name="email" type="email" required class="w-full p-2 rounded bg-gray-900 border border-gray-700" />
    </div>
    <div>
      <label class="block text-sm text-gray-300 mb-1">Password</label>
      <div class="relative">
        <input id="password_reg" name="password" type="password" required class="w-full p-2 pr-24 rounded bg-gray-900 border border-gray-700" />
        <button id="togglePasswordReg" type="button" class="absolute right-1 top-1 text-xs px-3 py-1 bg-gray-700 rounded">Show</button>
      </div>
    </div>
    <div>
      <button type="submit" class="px-4 py-2 bg-indigo-600 rounded hover:bg-indigo-500">Register</button>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
