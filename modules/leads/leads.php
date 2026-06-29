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
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['contact']; ?></td>
    <td><?php echo $row['service']; ?></td>
    <td><?php echo $row['status']; ?></td>

    <td class="action" class="badge">
    <a href="edit_leads.php?id=<?php echo $row['id']; ?>">Edit</a>
    <a href="delete_leads.php?id=<?php echo $row['id']; ?>">Delete</a>
    <br>
    <a href="update_status.php?id=<?php echo $row['id']; ?>&status=Won">Won</a>
    <a href="update_status.php?id=<?php echo $row['id']; ?>&status=Lost">Lost</a>
</td>
<td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>
      </table>
    </div>
  </div>

</div>
<?php include '../../includes/footer.php'; ?>