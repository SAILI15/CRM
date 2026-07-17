<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$pageCSS = ["assets/css/main.css", "assets/css/meetings.css"];
$pageJS  = "assets/js/meetings.js";
include '../../includes/header.php';
include '../../includes/sidebar.php';

$filter  = $_GET['filter'] ?? 'upcoming';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset  = ($page - 1) * $perPage;

$whereSql = $filter === 'past' ? "WHERE m.meeting_date < CURDATE()" : "WHERE m.meeting_date >= CURDATE()";
$order    = $filter === 'past' ? "ORDER BY m.meeting_date DESC, m.meeting_time DESC" : "ORDER BY m.meeting_date ASC, m.meeting_time ASC";

$total = $conn->query("SELECT COUNT(*) AS total FROM meetings m $whereSql")->fetch_assoc()['total'];
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $conn->prepare("SELECT m.*, c.name AS client_name FROM meetings m
    LEFT JOIN clients c ON m.client_id = c.id
    $whereSql $order LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$meetings = $stmt->get_result();
?>
<div class="main">
    <div class="top-bar">
        <h2>Meetings</h2>
        <div>
            <a href="calendar.php" class="btn btn-outline">Calendar View</a>
            <a href="add_meetings.php" class="btn btn-primary">+ Schedule Meeting</a>
        </div>
    </div>

    <div class="search-bar">
        <select id="meetingFilter">
            <option value="upcoming" <?= $filter==='upcoming'?'selected':'' ?>>Upcoming</option>
            <option value="past" <?= $filter==='past'?'selected':'' ?>>Past</option>
        </select>
    </div>

    <div class="table-box">
        <table>
            <tr><th>Client</th><th>Date</th><th>Time</th><th>Type</th><th>Notes</th><th>Actions</th></tr>
            <tbody id="meetingsTableBody">
            <?php if ($meetings->num_rows > 0): while ($row = $meetings->fetch_assoc()): ?>
            <tr>
                <td><?= e($row['client_name'] ?? '-') ?></td>
                <td><?= e(date('d M Y', strtotime($row['meeting_date']))) ?></td>
                <td><?= e(date('h:i A', strtotime($row['meeting_time']))) ?></td>
                <td><span class="badge meeting-type"><?= e($row['meeting_type']) ?></span></td>
                <td><?= e(mb_strimwidth($row['notes'] ?? '', 0, 40, '...')) ?></td>
                <td class="action">
                    <a href="edit_meetings.php?id=<?= (int)$row['id'] ?>">Edit</a>
                    <form method="POST" action="delete_meetings.php" class="inline-form" data-confirm="Cancel this meeting?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <button type="submit" class="btn-outline">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6">No meetings found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination" id="meetingsPagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <a href="#" data-page="<?= $p ?>" class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
</div>

<script>
window.meetingsCsrfField = <?= json_encode(csrf_field()) ?>;
</script>

<?php include '../../includes/footer.php'; ?>