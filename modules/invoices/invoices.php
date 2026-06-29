<?php
include '../../config/db.php';

$pageCSS = ["assets/css/invoices.css"];

include '../../includes/header.php';
include '../../includes/sidebar.php';

/* ======================================
   AUTO UPDATE OVERDUE STATUS
====================================== */
$conn->query("
    UPDATE invoices 
    SET status='Overdue'
    WHERE due_date < CURDATE()
    AND status='Pending'
");

/* ======================================
   FETCH DASHBOARD STATS
====================================== */
$totalInvoices = 0;
$pendingAmount = 0;
$paidAmount = 0;
$overdueAmount = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM invoices");
if ($result) {
    $totalInvoices = $result->fetch_assoc()['total'];
}

$result = $conn->query("
    SELECT IFNULL(SUM(total),0) AS total 
    FROM invoices 
    WHERE status='Pending'
");
if ($result) {
    $pendingAmount = $result->fetch_assoc()['total'];
}

$result = $conn->query("
    SELECT IFNULL(SUM(total),0) AS total 
    FROM invoices 
    WHERE status='Paid'
");
if ($result) {
    $paidAmount = $result->fetch_assoc()['total'];
}

$result = $conn->query("
    SELECT IFNULL(SUM(total),0) AS total 
    FROM invoices 
    WHERE status='Overdue'
");
if ($result) {
    $overdueAmount = $result->fetch_assoc()['total'];
}

/* ======================================
   FETCH INVOICES WITH CLIENT NAME
====================================== */
$invoices = $conn->query("
    SELECT invoices.*, leads.name AS client_name
    FROM invoices
    LEFT JOIN leads ON invoices.client_id = leads.id
    ORDER BY invoices.issue_date DESC
");
?>

<div class="main">

    <!-- Header -->
    <div class="topbar">
        <h1>Invoices</h1>
        <a href="add_invoices.php" class="btn btn-primary">+ New Invoice</a>
    </div>

    <!-- Search -->
    <input 
        type="text" 
        id="invoiceSearch" 
        class="invoice-search" 
        placeholder="Search invoices..."
    >

    <!-- Cards -->
    <div class="invoice-cards">

        <div class="invoice-card total">
            <h3>Total Invoices</h3>
            <h2><?= $totalInvoices ?></h2>
        </div>

        <div class="invoice-card pending">
            <h3>Pending Payments</h3>
            <h2>₹<?= number_format($pendingAmount, 2) ?></h2>
        </div>

        <div class="invoice-card paid">
            <h3>Paid</h3>
            <h2>₹<?= number_format($paidAmount, 2) ?></h2>
        </div>

        <div class="invoice-card overdue">
            <h3>Overdue</h3>
            <h2>₹<?= number_format($overdueAmount, 2) ?></h2>
        </div>

    </div>

    <!-- Table -->
    <div class="table-box">
        <table id="invoiceTable">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Invoice #</th>
                    <th>Status</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($invoices && $invoices->num_rows > 0): ?>

                <?php while ($row = $invoices->fetch_assoc()): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($row['client_name'] ?? 'Unknown Client') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['invoice_no']) ?>
                        </td>

                        <td>
                            <span class="status <?= strtolower($row['status']) ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>

                        <td>
                            <?= date('d M Y', strtotime($row['issue_date'])) ?>
                        </td>

                        <td>
                            <?= date('d M Y', strtotime($row['due_date'])) ?>
                        </td>

                        <td>
                            ₹<?= number_format($row['total'], 2) ?>
                        </td>

                        <td class="invoice-actions">

                            <a href="view_invoice.php?id=<?= $row['id'] ?>" class="btn-view">
                                View
                            </a>

                            <a href="edit_invoice.php?id=<?= $row['id'] ?>" class="btn-edit">
                                Edit
                            </a>

                            <a 
                                href="delete_invoice.php?id=<?= $row['id'] ?>"
                                class="btn-delete"
                                onclick="return confirm('Delete this invoice?')"
                            >
                                Delete
                            </a>

                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" style="text-align:center;">
                        No invoices found
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<!-- Search -->
<script>
document.getElementById("invoiceSearch").addEventListener("keyup", function () {

    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#invoiceTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter)
            ? ""
            : "none";
    });

});
</script>

<?php include '../../includes/footer.php'; ?>