<?php
require_once __DIR__ . '/../../db/config.php';

// 2. CRUD Logic
$message = '';
$messageType = ''; // 'success' or 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // --- ADD PERMISSION ---
    if ($action === 'add') {
        $permission_name = trim($_POST['permission_name'] ?? '');
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        if (empty($permission_name)) {
            $message = "Permission name cannot be empty.";
            $messageType = "error";
        } else {
            $stmt = $pdo->prepare("INSERT INTO permissions (permission_name, status) VALUES (:permission_name, :status)");
            $stmt->execute(['permission_name' => $permission_name, 'status' => $status]);
            $message = "Permission added successfully.";
            $messageType = "success";
        }
    }

    // --- EDIT PERMISSION ---
    if ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $permission_name = trim($_POST['permission_name'] ?? '');
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        if (empty($permission_name) || $id <= 0) {
            $message = "Invalid data provided for update.";
            $messageType = "error";
        } else {
            $stmt = $pdo->prepare("UPDATE permissions SET permission_name = :permission_name, status = :status WHERE id = :id");
            $stmt->execute(['permission_name' => $permission_name, 'status' => $status, 'id' => $id]);
            $message = "Permission updated successfully.";
            $messageType = "success";
        }
    }

    // --- DELETE PERMISSION ---
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM permissions WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $message = "Permission deleted successfully.";
            $messageType = "success";
        }
    }
}

// 3. Fetch Permissions for Table Display
$stmt = $pdo->query("SELECT * FROM permissions ORDER BY id DESC");
$permissions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Roles</title>
  <meta name="robots" content="noindex, nofollow">

  <?php require_once('../../inc/css.php'); ?>

  <style>
    .roles-table tbody tr .roles-row-actions {
      opacity: 1 !important;
      visibility: visible !important;
    }
    .roles-table tbody tr .roles-row-actions .roles-action {
      opacity: 1 !important;
      visibility: visible !important;
      transform: none !important;
    }

    /* Toast container - top right, above everything */
    .toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1090;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .toast {
      min-width: 280px;
      max-width: 360px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
      border: none;
      overflow: hidden;
    }

    .toast-header {
      padding: 10px 14px;
      font-weight: 600;
      font-size: 0.9rem;
      border-bottom: none;
    }

    .toast-body {
      padding: 12px 14px;
      font-size: 0.875rem;
    }

    .toast-success .toast-header { background-color: #e6f9ed; color: #0f5132; }
    .toast-success .toast-body  { background-color: #f0faf4; color: #0f5132; }

    .toast-error .toast-header { background-color: #fde8e8; color: #842029; }
    .toast-error .toast-body  { background-color: #fdf2f2; color: #842029; }

    .toast-icon {
      font-size: 1.1rem;
      margin-right: 6px;
    }
  </style>
</head>

<body>
  <?php
  require_once('../../inc/header.php');
  require_once('../../inc/mobile-menu.php');
  require_once('../../inc/sidebar.php');
  ?>

 
  <!-- Toast Container -->
  <div class="toast-container" id="toastContainer">
    <?php if ($message): ?>
      <div class="toast <?= $messageType === 'success' ? 'toast-success' : 'toast-error' ?>"
           role="alert"
           aria-live="assertive"
           aria-atomic="true"
           data-bs-delay="<?= $messageType === 'success' ? 3000 : 4000 ?>">
        <div class="toast-header">
          <i class="ph <?= $messageType === 'success' ? 'ph-check-circle' : 'ph-warning-circle' ?> toast-icon"></i>
          <strong class="me-auto"><?= $messageType === 'success' ? 'Success' : 'Error' ?></strong>
          <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"><?= htmlspecialchars($message) ?></div>
      </div>
    <?php endif; ?>
  </div>

  <main class="main">
    <div class="main-content page-roles">

     <!-- Page Header -->
      <div class="roles-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
          <h1 class="roles-title">Manage Permissions</h1>
        </div>
        <div class="roles-header-actions">
          <button class="users-btn-primary" data-bs-toggle="modal" data-bs-target="#addPermissionModal">
            <i class="ph ph-plus"></i> Add Permission
          </button>
        </div>
      </div>

     <!-- Permissions Card -->
      <div class="card roles-card">
        <div class="table-responsive">
          <div class="card-body">
            <table id="basicDataTable" class="table align-middle permissions-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Permission Name</th>
                  <th>Status</th>
                  <th>Created At</th>
                  <th class="roles-th-actions">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($permissions)): ?>
                  <tr>
                    <td colspan="5" class="text-center text-muted py-4">No permissions found. Add a new permission to get started.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($permissions as $index => $perm): 
                    $statusLabel = $perm['status'] == 1 ? 'Active' : 'Inactive';
                    $statusClass = $perm['status'] == 1 ? 'active' : 'inactive';
                    $formattedDate = date('M d, Y', strtotime($perm['created_at']));
                  ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                      <span class="users-cell-info">
                        <span class="users-cell-name"><?= htmlspecialchars($perm['permission_name']) ?></span>
                      </span>
                    </td>
                    <td><span class="status-pill <?= $statusClass ?>"><?= $statusLabel ?></span></td>
                    <td class="users-cell-muted"><?= $formattedDate ?></td>
                    <td>
                      <div class="permissions-row-actions" style="display: flex; gap: 8px;">
                        <a href="#" class="permissions-action" title="Edit" data-bs-toggle="modal" data-bs-target="#editPermissionModal<?= $perm['id'] ?>">
                          <i class="ph ph-pencil-simple"></i>
                        </a>
                        <a href="#" class="permissions-action danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deletePermissionModal<?= $perm['id'] ?>">
                          <i class="ph ph-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>

                  <!-- Edit Modal (Pre-filled via PHP, No JS required) -->
                  <div class="modal fade" id="editPermissionModal<?= $perm['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content users-modal">
                        <form method="POST" action="">
                          <input type="hidden" name="action" value="edit">
                          <input type="hidden" name="id" value="<?= $perm['id'] ?>">
                          <div class="modal-header users-modal-header">
                            <span class="users-modal-icon"><i class="ph ph-pencil-simple"></i></span>
                            <div><h5 class="modal-title">Edit Permission</h5></div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <div class="mb-3">
                              <label class="form-label">Permission Name</label>
                              <input type="text" name="permission_name" class="form-control" value="<?= htmlspecialchars($perm['permission_name']) ?>" required>
                            </div>
                            <div class="mb-3">
                              <label class="form-label">Status</label>
                              <select name="status" class="form-select" required>
                                <option value="1" <?= $perm['status'] == 1 ? 'selected' : '' ?>>Enable</option>
                                <option value="0" <?= $perm['status'] == 0 ? 'selected' : '' ?>>Disable</option>
                              </select>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="users-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="users-btn-primary"><i class="ph ph-check"></i> Update</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>

                  <!-- Delete Modal -->
                  <div class="modal fade" id="deletePermissionModal<?= $perm['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                      <div class="modal-content users-modal">
                        <form method="POST" action="">
                          <input type="hidden" name="action" value="delete">
                          <input type="hidden" name="id" value="<?= $perm['id'] ?>">
                          <div class="modal-header users-modal-header border-0 pb-0">
                            <span class="users-modal-icon text-danger"><i class="ph ph-trash"></i></span>
                            <div><h5 class="modal-title">Delete Permission</h5></div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <p class="text-muted mb-0">Are you sure you want to delete "<strong><?= htmlspecialchars($perm['permission_name']) ?></strong>"? This action cannot be undone.</p>
                          </div>
                          <div class="modal-footer border-0 pt-0">
                            <button type="button" class="users-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="users-btn-primary bg-danger border-danger"><i class="ph ph-trash"></i> Delete</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>

                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

     <!-- Add Permission Modal -->
      <div class="modal fade" id="addPermissionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content users-modal">
            <form method="POST" action="">
              <input type="hidden" name="action" value="add">
              <div class="modal-header users-modal-header">
                <span class="users-modal-icon"><i class="ph ph-plus-circle"></i></span>
                <div><h5 class="modal-title">Add New Permission</h5></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Permission Name</label>
                  <input type="text" name="permission_name" class="form-control" placeholder="e.g. manage_users, view_reports" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select" required>
                    <option value="1">Enable</option>
                    <option value="0">Disable</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="users-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="users-btn-primary"><i class="ph ph-check"></i> Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>

    <?php require_once('../../inc/footer.php'); ?>
  </main>

  <a href="#" class="back-to-top">
    <i class="ph ph-arrow-up"></i>
  </a>

  <?php require_once('../../inc/js.php'); ?>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // DataTable
      if (document.getElementById('basicDataTable')) {
        new simpleDatatables.DataTable('#basicDataTable', {
          perPage: 10,
          perPageSelect: [5, 10, 25, 50],
          labels: {
            placeholder: 'Search roles...',
            perPage: '{select} entries per page',
            noRows: 'No roles found',
            info: 'Showing {start} to {end} of {rows} entries'
          }
        });
      }

      // Auto-show toast only if PHP rendered one
      const toastEl = document.querySelector('#toastContainer .toast');
      if (toastEl) {
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
      }
    });
  </script>
</body>
</html>