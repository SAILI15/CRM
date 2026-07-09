<?php
include '../../config/db.php';
$pageCSS = ["assets/css/leads.css"];
$pageJS = "assets/js/leads.js";

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

  <div class="main">
    <div class="top-bar">
    <h1>Leads</h1>
    <a href="add_leads.php" class="btn btn-primary">+ Add Lead</a> 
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

<?php
$result = $conn->query("SELECT * FROM leads");

while($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?= e($row['name']) ?></td>
    <td><?= e($row['contact']) ?></td>
    <td><?= e($row['service']) ?></td>
    <td><?= e($row['status']) ?></td>

    <td class="action">
    <a href="edit_leads.php?id=<?= (int)$row['id'] ?>">Edit</a>
    <form method="POST" action="delete_leads.php" onsubmit="return confirm('Delete this lead?');" style="display:inline;">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <button type="submit" class="btn-outline">Delete</button>
    </form>
    <br>
    <form method="POST" action="update_status.php" style="display:inline;">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <button type="submit" name="status" value="Won" class="btn-outline">Won</button>
        <button type="submit" name="status" value="Lost" class="btn-outline">Lost</button>
    </form>
</td>
<td><?= e($row['created_at']) ?></td>
</tr>
<?php } ?>
      </table>
    </div>
  </div>

</div>
<?php include '../../includes/footer.php'; ?>