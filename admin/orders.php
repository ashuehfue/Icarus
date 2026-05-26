<?php
// ── admin/orders.php — Admin Orders Dashboard ────────────────
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once __DIR__ . '/../db.php';

// ── Handle status update ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $allowed = ['pending', 'completed', 'cancelled'];
    $newStatus = $_POST['status'];
    $orderId   = intval($_POST['order_id']);

    if (in_array($newStatus, $allowed) && $orderId > 0) {
        $upd = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $upd->bind_param('si', $newStatus, $orderId);
        $upd->execute();
        $upd->close();
    }
    header('Location: orders.php');
    exit();
}

// ── Fetch all orders ──────────────────────────────────────────
$result = $conn->query('SELECT * FROM orders ORDER BY ordered_at DESC');
$orders = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();

// ── Summary counts ────────────────────────────────────────────
$total     = count($orders);
$pending   = count(array_filter($orders, fn($o) => $o['status'] === 'pending'));
$completed = count(array_filter($orders, fn($o) => $o['status'] === 'completed'));
$cancelled = count(array_filter($orders, fn($o) => $o['status'] === 'cancelled'));
$revenue   = array_sum(array_column(
    array_filter($orders, fn($o) => $o['status'] === 'completed'),
    'total'
));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Cozy Crafts – Admin Orders</title>
<style>
  /* ── Variables ── */
  :root {
    --pink:       #db72b0;
    --pink-light: #fce4f3;
    --pink-dark:  #b5508e;
    --card:       #fff;
    --bg:         #fdf0f8;
    --text:       #333;
    --muted:      #888;
    --shadow:     0 4px 18px rgba(219,114,176,0.13);
    --line:       #f0c0e0;
    --radius:     14px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
  }

  /* ── Top bar ── */
  .top-bar {
    background: var(--pink);
    color: #fff;
    padding: 12px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.12);
  }
  .top-bar h1 { font-size: 20px; font-weight: 700; letter-spacing: .5px; }
  .top-bar-links { display: flex; gap: 10px; }
  .top-bar a {
    color: #fff;
    text-decoration: none;
    background: rgba(255,255,255,0.18);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    transition: background .2s;
  }
  .top-bar a:hover { background: rgba(255,255,255,0.32); }
  .top-bar a.danger {
    background: rgba(229,57,53,0.25);
  }
  .top-bar a.danger:hover { background: rgba(229,57,53,0.45); }

  /* ── Main layout ── */
  .container {
    max-width: 1100px;
    margin: 32px auto;
    padding: 0 20px;
  }

  /* ── Summary cards ── */
  .summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 16px;
    margin-bottom: 30px;
  }
  .summary-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 20px 18px;
    box-shadow: var(--shadow);
    border: 1px solid var(--line);
    text-align: center;
  }
  .summary-card .label {
    font-size: 12px;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .8px;
    margin-bottom: 8px;
  }
  .summary-card .value {
    font-size: 28px;
    font-weight: 700;
    color: var(--pink);
  }
  .summary-card .value.green  { color: #38a169; }
  .summary-card .value.red    { color: #e53e3e; }
  .summary-card .value.orange { color: #dd6b20; }

  /* ── Table card ── */
  .table-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--line);
    overflow: hidden;
  }
  .table-card-header {
    padding: 18px 24px;
    border-bottom: 1px solid var(--line);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
  }
  .table-card-header h2 {
    font-size: 17px;
    color: var(--pink-dark);
  }
  .filter-input {
    padding: 7px 14px;
    border: 1.5px solid var(--line);
    border-radius: 20px;
    font-size: 13px;
    outline: none;
    color: var(--text);
    background: var(--bg);
  }
  .filter-input:focus { border-color: var(--pink); }

  table { width: 100%; border-collapse: collapse; }
  thead tr { background: var(--pink-light); }
  th {
    padding: 12px 16px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: var(--pink-dark);
    text-transform: uppercase;
    letter-spacing: .6px;
  }
  td {
    padding: 13px 16px;
    border-bottom: 1px solid var(--line);
    font-size: 14px;
    vertical-align: middle;
  }
  tbody tr:last-child td { border-bottom: none; }
  tbody tr:hover { background: #fff8fd; }

  /* ── Status badge ── */
  .badge {
    display: inline-block;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: capitalize;
  }
  .badge-pending   { background: #fef3c7; color: #92400e; }
  .badge-completed { background: #c6f6d5; color: #22543d; }
  .badge-cancelled { background: #fed7d7; color: #742a2a; }

  /* ── Status form ── */
  .status-form { display: flex; gap: 6px; align-items: center; }
  .status-select {
    padding: 5px 10px;
    border: 1.5px solid var(--line);
    border-radius: 8px;
    font-size: 13px;
    color: var(--text);
    background: #fff;
    cursor: pointer;
  }
  .status-select:focus { border-color: var(--pink); outline: none; }
  .save-btn {
    background: var(--pink);
    color: #fff;
    border: none;
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s;
  }
  .save-btn:hover { background: var(--pink-dark); }

  /* ── Empty state ── */
  .empty {
    text-align: center;
    padding: 50px 20px;
    color: var(--muted);
  }
  .empty span { font-size: 40px; display: block; margin-bottom: 12px; }

  /* ── Footer ── */
  footer {
    text-align: center;
    padding: 24px;
    color: var(--muted);
    font-size: 13px;
  }

  /* ── Toast ── */
  #toast {
    position: fixed;
    bottom: 28px;
    right: 28px;
    background: var(--pink);
    color: #fff;
    padding: 12px 22px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 4px 16px rgba(0,0,0,0.18);
    opacity: 0;
    transform: translateY(16px);
    transition: all .3s ease;
    z-index: 9999;
    pointer-events: none;
  }
  #toast.show { opacity: 1; transform: translateY(0); }
</style>
</head>
<body>

<!-- Top Admin Bar -->
<div class="top-bar">
  <h1>🌸 Cozy Crafts — Admin Orders</h1>
  <div class="top-bar-links">
    <a href="../products.php">← Back to Products</a>
    <a href="../logout.php" class="danger">🚪 Logout</a>
  </div>
</div>

<div class="container">

  <!-- Summary Cards -->
  <div class="summary-grid">
    <div class="summary-card">
      <div class="label">Total Orders</div>
      <div class="value"><?= $total ?></div>
    </div>
    <div class="summary-card">
      <div class="label">Pending</div>
      <div class="value orange"><?= $pending ?></div>
    </div>
    <div class="summary-card">
      <div class="label">Completed</div>
      <div class="value green"><?= $completed ?></div>
    </div>
    <div class="summary-card">
      <div class="label">Cancelled</div>
      <div class="value red"><?= $cancelled ?></div>
    </div>
    <div class="summary-card">
      <div class="label">Revenue</div>
      <div class="value">$<?= number_format($revenue, 2) ?></div>
    </div>
  </div>

  <!-- Orders Table -->
  <div class="table-card">
    <div class="table-card-header">
      <h2>📋 All Orders</h2>
      <input class="filter-input" id="searchFilter" placeholder="🔍 Search orders..." oninput="filterTable()" />
    </div>

    <?php if (count($orders) === 0): ?>
      <div class="empty">
        <span>🛒</span>
        No orders yet. Once customers checkout, orders will appear here.
      </div>
    <?php else: ?>
    <table id="ordersTable">
      <thead>
        <tr>
          <th>#ID</th>
          <th>Product</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Status</th>
          <th>Date</th>
          <th>Update</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
          <td><strong>#<?= $order['id'] ?></strong></td>
          <td><?= htmlspecialchars($order['product_name']) ?></td>
          <td>$<?= number_format($order['price'], 2) ?></td>
          <td><?= $order['qty'] ?></td>
          <td><strong>$<?= number_format($order['total'], 2) ?></strong></td>
          <td>
            <span class="badge badge-<?= $order['status'] ?>">
              <?= ucfirst($order['status']) ?>
            </span>
          </td>
          <td><?= date('M d, Y h:i A', strtotime($order['ordered_at'])) ?></td>
          <td>
            <form method="POST" class="status-form" onsubmit="showToast()">
              <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
              <select name="status" class="status-select">
                <option value="pending"   <?= $order['status']==='pending'   ? 'selected':'' ?>>Pending</option>
                <option value="completed" <?= $order['status']==='completed' ? 'selected':'' ?>>Completed</option>
                <option value="cancelled" <?= $order['status']==='cancelled' ? 'selected':'' ?>>Cancelled</option>
              </select>
              <button type="submit" class="save-btn">Save</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>

<footer>
  &copy; INF244 | Guevarra, Rica M. — Cozy Crafts Admin Panel
</footer>

<div id="toast">✅ Status updated!</div>

<script>
function filterTable() {
  const q    = document.getElementById('searchFilter').value.toLowerCase();
  const rows = document.querySelectorAll('#ordersTable tbody tr');
  rows.forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

function showToast() {
  const t = document.getElementById('toast');
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2500);
}

// Auto-show toast if redirected after update
<?php if (isset($_GET['updated'])): ?>
showToast();
<?php endif; ?>
</script>

</body>
</html>
