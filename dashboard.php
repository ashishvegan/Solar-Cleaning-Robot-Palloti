<?php
// Copy Code
require_once 'config.php';
require_login();

$page_title = 'Dashboard';
include 'title.php';

// Handle schedule create
$schedule_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['schedule_datetime'])) {
    $dt = trim($_POST['schedule_datetime']);
    if ($dt) {
        $scheduled_at = date('Y-m-d H:i:s', strtotime($dt));
        $stmt = $pdo->prepare("INSERT INTO cleaning_schedules (user_id, scheduled_at) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $scheduled_at]);
        $schedule_msg = 'Scheduled successfully.';
    }
}

// Delete schedule
if (isset($_GET['delete_schedule'])) {
    $id = (int)$_GET['delete_schedule'];
    $stmt = $pdo->prepare("DELETE FROM cleaning_schedules WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    header('Location: dashboard.php');
    exit;
}

// Fetch schedules
$stmt = $pdo->prepare("SELECT * FROM cleaning_schedules WHERE user_id = ? ORDER BY scheduled_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$schedules = $stmt->fetchAll();

// Card 2: pagination for data table (from table `data`)
$perPage = 8;
$page = max(1, (int)($_GET['p'] ?? 1));
$offset = ($page - 1) * $perPage;

$total_stmt = $pdo->query("SELECT COUNT(*) AS cnt FROM data");
$total = (int)$total_stmt->fetch()['cnt'];
$pages = max(1, ceil($total / $perPage));

$stmt = $pdo->prepare("SELECT * FROM data ORDER BY recorded_at DESC LIMIT :l OFFSET :o");
$stmt->bindValue(':l', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':o', $offset, PDO::PARAM_INT);
$stmt->execute();
$data_rows = $stmt->fetchAll();

// Card 3: data for chart (last 30 entries)
$chart_stmt = $pdo->query("SELECT battery_voltage, recorded_at FROM data ORDER BY recorded_at DESC LIMIT 30");
$chart_rows = array_reverse($chart_stmt->fetchAll()); // reverse for chronological
?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
  <!-- Card 1: Schedule Cleaning -->
  <div class="bg-gray-800 rounded-lg p-5 shadow">
    <h3 class="text-lg font-semibold mb-3">Schedule Cleaning</h3>
    <?php if ($schedule_msg): ?>
      <div class="bg-green-700 p-2 rounded mb-3"><?php echo htmlspecialchars($schedule_msg); ?></div>
    <?php endif; ?>
    <form method="POST" class="space-y-3">
      <label class="text-sm text-gray-300">Select Date & Time</label>
      <input name="schedule_datetime" type="datetime-local" required class="w-full p-2 rounded bg-gray-900 border border-gray-700" />
      <div class="flex items-center justify-between">
        <button class="px-3 py-2 bg-indigo-600 rounded">Save Schedule</button>
      </div>
    </form>

    <div class="mt-4">
      <h4 class="text-sm text-gray-300 mb-2">Your Scheduled Cleanings</h4>
      <table class="w-full text-sm table-auto">
        <thead class="text-gray-400">
          <tr><th class="p-2">#</th><th class="p-2">Scheduled At</th><th class="p-2">Action</th></tr>
        </thead>
        <tbody>
          <?php foreach ($schedules as $i => $s): ?>
            <tr class="border-t border-gray-700 text-center">
              <td class="p-2"><?php echo $i+1; ?></td>
              <td class="p-2"><?php echo date('d-m-Y h:i a', strtotime($s['scheduled_at'])); ?></td>
              <td class="p-2"><a href="?delete_schedule=<?php echo $s['id']; ?>" class="text-red-400">Delete</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($schedules)): ?>
            <tr><td colspan="3" class="p-2 text-gray-400">No schedules</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Card 3: Voltage Graph -->
  <div class="bg-gray-800 rounded-lg p-5 shadow">
    <h3 class="text-lg font-semibold mb-3">Battery Voltage (Last 30)</h3>
    <canvas id="voltageChart" height="160"></canvas>
  </div>
</div>

<!-- Card 2: Saved Parameters with pagination -->
<div class="bg-gray-800 rounded-lg p-5 shadow mt-6">
  <h3 class="text-lg font-semibold mb-3">Saved Parameters</h3>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="text-gray-400">
        <tr>
          <th class="p-2">Sr. No.</th>
          <th class="p-2">Battery %</th>
          <th class="p-2">Motor Status</th>
          <th class="p-2">Cleaning Status</th>
          <th class="p-2">Battery Voltage</th>
          <th class="p-2">Time</th>
          <th class="p-2">Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($data_rows as $idx => $r): ?>
          <tr class="border-t border-gray-700 text-center">
            <td class="p-2"><?php echo $offset + $idx + 1; ?></td>
            <td class="p-2"><?php echo htmlspecialchars($r['battery_percent']) . '%'; ?></td>
            <td class="p-2"><?php echo htmlspecialchars($r['motor_status']); ?></td>
            <td class="p-2"><?php echo htmlspecialchars($r['cleaning_status']); ?></td>
            <td class="p-2"><?php echo htmlspecialchars($r['battery_voltage']) . 'V'; ?></td>
            <td class="p-2"><?php echo date('h:i a', strtotime($r['recorded_at'])); ?></td>
            <td class="p-2"><?php echo date('d-m-Y', strtotime($r['recorded_at'])); ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($data_rows)): ?>
          <tr><td colspan="7" class="p-2 text-gray-400">No data recorded yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="mt-4 flex items-center justify-center space-x-2">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <a href="?p=<?php echo $i; ?>" class="px-3 py-1 rounded <?php echo $i==$page ? 'bg-indigo-600' : 'bg-gray-700'; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
  </div>
</div>

<script>
  // Chart data from PHP
  const chartLabels = <?php echo json_encode(array_map(function($r){ return date('d-m H:i', strtotime($r['recorded_at'])); }, $chart_rows)); ?>;
  const chartData = <?php echo json_encode(array_map(function($r){ return (float)$r['battery_voltage']; }, $chart_rows)); ?>;

  window.addEventListener('DOMContentLoaded', function(){
    const ctx = document.getElementById('voltageChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: chartLabels,
        datasets: [{
          label: 'Voltage (V)',
          data: chartData,
          tension: 0.3,
          borderWidth: 2,
          borderColor: '#60a5fa',
          backgroundColor: 'rgba(96,165,250,0.08)',
          fill: true,
          pointRadius: 2
        }]
      },
      options: {
        plugins: { legend: { labels: { color: '#cbd5e1' } } },
        scales: {
          x: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(255,255,255,0.03)' } },
          y: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(255,255,255,0.03)' } }
        }
      }
    });
  });
</script>

<?php include 'footer.php'; ?>
