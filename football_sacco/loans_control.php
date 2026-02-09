<?php
require_once 'admin_header.php';
require_once 'db.php'; // ensure $pdo is defined

// Process approve/reject if requested via GET
if (!empty($_GET['action']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'] === 'approve' ? 'approved' : ($_GET['action'] === 'reject' ? 'rejected' : null);
    if ($action) {
        $u = $pdo->prepare("UPDATE loans SET status = ? WHERE id = ?");
        $u->execute([$action, $id]);
        header('Location: loans_control.php');
        exit;
    }
}

// Fetch loans
$stmt = $pdo->prepare("
    SELECT l.id, l.user_id, l.amount, l.balance, l.status, l.applied_on, u.name AS full_name
    FROM loans l
    JOIN users u ON u.id = l.user_id
    ORDER BY l.applied_on DESC
");
$stmt->execute();
$loans = $stmt->fetchAll();
?>

<div class="container-fluid py-3">
  <div class="card w-100 shadow-sm">
    <div class="card-body">
      <!-- Header with large button -->
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h4 class="mb-2 mb-md-0">Loans Control</h4>
        <a href="issue_loan.php" class="btn btn-success btn-lg">
          <i class="bi bi-cash-stack"></i> Issue Loan
        </a>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Member</th>
              <th>Amount</th>
              <th>Balance</th>
              <th>Status</th>
              <th>Applied</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($loans)): ?>
              <?php foreach ($loans as $l): ?>
                <tr>
                  <td><?= $l['id'] ?></td>
                  <td><?= htmlspecialchars($l['full_name']) ?></td>
                  <td><?= number_format($l['amount'],2) ?></td>
                  <td><?= number_format($l['balance'],2) ?></td>
                  <td><?= htmlspecialchars(ucfirst($l['status'])) ?></td>
                  <td><?= htmlspecialchars($l['applied_on']) ?></td>
                  <td class="d-flex gap-2 flex-wrap">
                    <?php if ($l['status'] === 'pending'): ?>
                      <a class="btn btn-success btn-sm" href="loans_control.php?action=approve&id=<?= $l['id'] ?>">
                        <i class="bi bi-check-circle-fill"></i> Approve
                      </a>
                      <a class="btn btn-warning btn-sm" href="loans_control.php?action=reject&id=<?= $l['id'] ?>">
                        <i class="bi bi-x-circle-fill"></i> Reject
                      </a>
                    <?php else: ?>
                      <span class="text-muted">—</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center">No loans found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once 'admin_footer.php'; ?>
