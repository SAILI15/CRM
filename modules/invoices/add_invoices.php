<?php
include '../../config/db.php';

$pageCSS = [
    "assets/css/main.css",
    "assets/css/invoices.css"
];

include '../../includes/header.php';
include '../../includes/sidebar.php';

/* ==========================
   SAVE FORM
========================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $client_id   = $_POST['client_id'];
    $invoice_no  = trim($_POST['invoice_no']);
    $total       = $_POST['total'];
    $status      = $_POST['status'];
    $issue_date  = $_POST['issue_date'];
    $due_date    = $_POST['due_date'];

    $stmt = $conn->prepare("
        INSERT INTO invoices
        (client_id, invoice_no, total, status, issue_date, due_date)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isdsss",
        $client_id,
        $invoice_no,
        $total,
        $status,
        $issue_date,
        $due_date
    );

    if ($stmt->execute()) {
        header("Location: invoices.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}

/* ==========================
   FETCH CLIENTS
========================== */
$clients = $conn->query("SELECT id, name FROM leads ORDER BY name ASC");
?>

<div class="main">

    <div class="topbar">
        <h1>Add Invoice</h1>
        <a href="invoices.php" class="btn btn-secondary">← Back</a>
    </div>

    <div class="table-box" style="max-width:700px;">

      <form method="POST" class="invoice-form">

    <!-- Client -->
    <div class="form-group">
        <label for="client_id">Client</label>
        <select name="client_id" id="client_id" required>
            <option value="">Select Client</option>

            <?php while($row = $clients->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>">
                    <?= htmlspecialchars($row['name']) ?>
                </option>
            <?php endwhile; ?>

        </select>
    </div>

    <!-- Invoice Number -->
    <div class="form-group">
        <label for="invoice_no">Invoice Number</label>
        <input 
            type="text" 
            name="invoice_no" 
            id="invoice_no"
            placeholder="INV-1001"
            required
        >
    </div>

    <!-- Total Amount -->
    <div class="form-group">
        <label for="total">Total Amount</label>
        <input 
            type="number" 
            step="0.01"
            name="total"
            id="total"
            placeholder="Enter amount"
            required
        >
    </div>

    <!-- Status -->
    <div class="form-group">
        <label for="status">Status</label>
        <select name="status" id="status">
            <option value="Pending">Pending</option>
            <option value="Paid">Paid</option>
            <option value="Overdue">Overdue</option>
        </select>
    </div>

    <!-- Issue Date -->
    <div class="form-group">
        <label for="issue_date">Issue Date</label>
        <input 
            type="date"
            name="issue_date"
            id="issue_date"
            required
        >
    </div>

    <!-- Due Date -->
    <div class="form-group">
        <label for="due_date">Due Date</label>
        <input 
            type="date"
            name="due_date"
            id="due_date"
            required
        >
    </div>

    <!-- Button -->
    <div class="form-group full-width">
        <button type="submit" class="btn btn-primary">
            Save Invoice
        </button>
    </div>

</form>

</div>
</div>

<?php include '../../includes/footer.php'; ?>