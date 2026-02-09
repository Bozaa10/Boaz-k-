<?php
require_once 'admin_header.php';
require_once 'db.php'; // $pdo must be defined here

// Fetch members
try {
    $stmt = $pdo->prepare("SELECT id, name, email, phone, created_at FROM users WHERE role = 'member' ORDER BY created_at DESC");
    $stmt->execute();
    $members = $stmt->fetchAll();
} catch (Exception $e) {
    $members = [];
    $error_message = $e->getMessage();
}
?>

<!-- Full-width container -->
<div class="container-fluid py-3">
  <div class="card w-100 shadow-sm">
    <div class="card-body">
      
      <!-- Header with large buttons -->
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h4 class="mb-2 mb-md-0">Manage Members</h4>
        <a href="add_member.php" class="btn btn-success btn-lg">
          <i class="bi bi-person-plus-fill"></i> Add Member
        </a>
      </div>

      <!-- Error message -->
      <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
      <?php endif; ?>

      <!-- Responsive table -->
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Joined</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($members)): ?>
              <?php foreach ($members as $m): ?>
                <tr>
                  <td><?= htmlspecialchars($m['id']) ?></td>
                  <td><?= htmlspecialchars($m['name']) ?></td>
                  <td><?= htmlspecialchars($m['email']) ?></td>
                  <td><?= htmlspecialchars($m['phone']) ?></td>
                  <td><?= htmlspecialchars($m['created_at']) ?></td>
                  <td class="d-flex gap-2 flex-wrap">
                    <a class="btn btn-primary btn-sm" href="edit_member.php?id=<?= $m['id'] ?>">
                      <i class="bi bi-pencil-fill"></i> Edit
                    </a>
                    <a class="btn btn-danger btn-sm" href="delete_member.php?id=<?= $m['id'] ?>" onclick="return confirm('Delete member?')">
                      <i class="bi bi-trash-fill"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">No members found.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once 'admin_footer.php'; ?>
