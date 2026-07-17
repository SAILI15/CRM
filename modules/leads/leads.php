<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';
$pageCSS = ["assets/css/leads.css"];
$pageJS = "assets/js/leads.js";

include '../../includes/header.php';
include '../../includes/sidebar.php';

$search  = trim($_GET['search'] ?? '');
$status  = $_GET['status'] ?? '';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

$allowedStatuses = ['New','Contacted','Proposal Sent','Negotiation','Won','Lost'];

$where = []; $params = []; $types = '';
if ($search !== '') {
    $where[] = "(name LIKE ? OR contact LIKE ? OR service LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like);
    $types .= 'sss';
}
if (in_array($status, $allowedStatuses, true)) {
    $where[] = "status = ?";
    $params[] = $status;
    $types .= 's';
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM leads $whereSql");
if ($params) bind_statement($countStmt, $types, $params);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $conn->prepare("SELECT * FROM leads $whereSql ORDER BY id DESC LIMIT ? OFFSET ?");
$allParams = array_merge($params, [$perPage, $offset]);
bind_statement($stmt, $types . 'ii', $allParams);
$stmt->execute();
$result = $stmt->get_result();
?>

  <div class="main">
    <div class="top-bar">
    <h1>Leads</h1>
    <a href="add_leads.php" class="btn btn-primary">+ Add Lead</a> 
</div>

    <div class="search-bar">
        <input type="text" id="leadSearch" value="<?= e($search) ?>" placeholder="Search leads">
        <select id="leadStatusFilter">
            <option value="">All Status</option>
            <?php foreach ($allowedStatuses as $opt): ?>
                <option value="<?= e($opt) ?>" <?= $status===$opt?'selected':'' ?>><?= e($opt) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="table-box">
      <table>
        <tr>
          <th>Name</th>
          <th>Contact</th>
          <th>Service</th>
          <th>Status</th>
          <th>Action</th>
          <th>Time</th>
        </tr>
        <tbody id="leadsTableBody">
<?php if ($result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= e($row['name']) ?></td>
    <td><?= e($row['contact']) ?></td>
    <td><?= e($row['service']) ?></td>
    <td><?= e($row['status']) ?></td>
    <td class="action">
    <a href="edit_leads.php?id=<?= (int)$row['id'] ?>">Edit</a>
    <form method="POST" action="delete_leads.php" class="inline-form" data-confirm="Delete this lead?">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <button type="submit" class="btn-outline">Delete</button>
    </form>
    <br>
    <form method="POST" action="update_status.php" class="inline-form">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <button type="submit" name="status" value="Won" class="btn-outline">Won</button>
        <button type="submit" name="status" value="Lost" class="btn-outline">Lost</button>
    </form>
</td>
<td><?= e(date('d M Y', strtotime($row['created_at']))) ?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="6">No leads found</td></tr>
<?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="pagination" id="leadsPagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <a href="#" data-page="<?= $p ?>" class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
  </div>

<script>
window.leadsCsrfField = <?= json_encode(csrf_field()) ?>;
</script>

<?php include '../../includes/footer.php'; ?>