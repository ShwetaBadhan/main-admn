<?php
require_once __DIR__ . '/../../db/config.php';

// 2. CRUD Logic
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // --- ADD ROLE ---
    if ($action === 'add') {
        $role_name = trim($_POST['role_name'] ?? '');
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        if (empty($role_name)) {
            $message = "Role name cannot be empty.";
            $messageType = "error";
        } else {
            $stmt = $pdo->prepare("INSERT INTO roles (role_name, status) VALUES (:role_name, :status)");
            $stmt->execute(['role_name' => $role_name, 'status' => $status]);
            $message = "Role added successfully.";
            $messageType = "success";
        }
    }

    // --- EDIT ROLE ---
    if ($action === 'edit') {
        $role_id = (int)($_POST['role_id'] ?? 0);
        $role_name = trim($_POST['role_name'] ?? '');
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        if (empty($role_name) || $role_id <= 0) {
            $message = "Invalid data provided for update.";
            $messageType = "error";
        } else {
            $stmt = $pdo->prepare("UPDATE roles SET role_name = :role_name, status = :status WHERE id = :role_id");
            $stmt->execute(['role_name' => $role_name, 'status' => $status, 'role_id' => $role_id]);
            $message = "Role updated successfully.";
            $messageType = "success";
        }
    }

    // --- DELETE ROLE ---
    if ($action === 'delete') {
        $role_id = (int)($_POST['role_id'] ?? 0);
        if ($role_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM roles WHERE id = :role_id");
            $stmt->execute(['role_id' => $role_id]);
            $message = "Role deleted successfully.";
            $messageType = "success";
        }
    }

    // --- ASSIGN PERMISSIONS ---
    if ($action === 'assign_permissions') {
        $role_id = (int)($_POST['role_id'] ?? 0);
        // permission_ids is an array from checkboxes; if none checked, it's empty
        $permission_ids = isset($_POST['permission_ids']) ? $_POST['permission_ids'] : [];

        if ($role_id <= 0) {
            $message = "Invalid role selected.";
            $messageType = "error";
        } else {
            try {
                $pdo->beginTransaction();

                // Delete existing assignments for this role
                $stmt = $pdo->prepare("DELETE FROM role_permissions WHERE role_id = :role_id");
                $stmt->execute(['role_id' => $role_id]);

                // Insert new assignments (only if any were checked)
                if (!empty($permission_ids)) {
                    $stmt = $pdo->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (:role_id, :permission_id)");
                    foreach ($permission_ids as $perm_id) {
                        $stmt->execute(['role_id' => $role_id, 'permission_id' => (int)$perm_id]);
                    }
                }

                $pdo->commit();
                $message = "Permissions assigned successfully.";
                $messageType = "success";
            } catch (Exception $e) {
                $pdo->rollBack();
                $message = "Failed to assign permissions: " . $e->getMessage();
                $messageType = "error";
            }
        }
    }
}

// 3. Fetch Roles
$stmt = $pdo->query("SELECT * FROM roles ORDER BY id DESC");
$roles = $stmt->fetchAll();

// 4. Fetch All Permissions (for the assign modal)
$stmt = $pdo->query("SELECT * FROM permissions WHERE status = 1 ORDER BY permission_name ASC");
$all_permissions = $stmt->fetchAll();

// 5. Fetch Currently Assigned Permissions per Role (for pre-checking)
$assigned_map = []; // [role_id => [permission_id => true]]
if (!empty($roles)) {
    $role_ids = array_column($roles, 'id');
    $placeholders = implode(',', array_fill(0, count($role_ids), '?'));
    $stmt = $pdo->prepare("SELECT role_id, permission_id FROM role_permissions WHERE role_id IN ($placeholders)");
    $stmt->execute($role_ids);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $assigned_map[$row['role_id']][$row['permission_id']] = true;
    }
}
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

    /* Toast container */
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
    .toast-icon { font-size: 1.1rem; margin-right: 6px; }

    /* Permission checkbox list inside modal */
    .permission-list {
      max-height: 320px;
      overflow-y: auto;
      padding: 4px 0;
      border: 1px solid #eef2f7;
      border-radius: 8px;
      background: #fafbfc;
    }
    .permission-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-bottom: 1px solid #f1f5f9;
      transition: background-color .12s ease;
    }
    .permission-item:last-child { border-bottom: none; }
    .permission-item:hover { background-color: #f1f5f9; }
    .permission-item input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: #4f46e5;
      cursor: pointer;
    }
    .permission-item label {
      margin: 0;
      font-size: 0.9rem;
      color: #1e293b;
      cursor: pointer;
      flex: 1;
    }
    .permission-item .perm-id {
      font-size: 0.75rem;
      color: #94a3b8;
      font-weight: 500;
    }
    .permission-empty {
      padding: 24px 14px;
      text-align: center;
      color: #64748b;
      font-size: 0.875rem;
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
          <h1 class="roles-title">Manage Roles</h1>
        </div>
        <div class="roles-header-actions">
          <button class="users-btn-primary" data-bs-toggle="modal" data-bs-target="#addRoleModal">
            <i class="ph ph-plus"></i> Add Role
          </button>
        </div>
      </div>

      <!-- Roles Card -->
      <div class="card roles-card">
        <div class="table-responsive">
          <div class="card-body">
            <table id="basicDataTable" class="table align-middle roles-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Role Name</th>
                  <th>Status</th>
                  <th>Created At</th>
                  <th class="roles-th-actions">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($roles)): ?>
                  <tr>
                    <td colspan="5" class="text-center text-muted py-4">No roles found. Add a new role to get started.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($roles as $index => $role):
                    $statusLabel = $role['status'] == 1 ? 'Active' : 'Inactive';
                    $statusClass = $role['status'] == 1 ? 'active' : 'inactive';
                    $formattedDate = date('M d, Y', strtotime($role['created_at']));
                  ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                      <span class="users-cell-info">
                        <span class="users-cell-name"><?= htmlspecialchars($role['role_name']) ?></span>
                      </span>
                    </td>
                    <td><span class="status-pill <?= $statusClass ?>"><?= $statusLabel ?></span></td>
                    <td class="users-cell-muted"><?= $formattedDate ?></td>
                    <td>
                      <div class="roles-row-actions" style="display: flex; gap: 8px;">
                        <!-- Assign Permissions Button -->
                        <a href="#" class="roles-action" title="Assign Permissions" data-bs-toggle="modal" data-bs-target="#assignPermissionsModal<?= $role['id'] ?>">
                          <i class="ph ph-shield-check"></i>
                        </a>
                        <!-- Edit -->
                        <a href="#" class="roles-action" title="Edit" data-bs-toggle="modal" data-bs-target="#editRoleModal<?= $role['id'] ?>">
                          <i class="ph ph-pencil-simple"></i>
                        </a>
                        <!-- Delete -->
                        <a href="#" class="roles-action danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteRoleModal<?= $role['id'] ?>">
                          <i class="ph ph-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>

                  <!-- Assign Permissions Modal -->
                  <div class="modal fade" id="assignPermissionsModal<?= $role['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content users-modal">
                        <form method="POST" action="">
                          <input type="hidden" name="action" value="assign_permissions">
                          <input type="hidden" name="role_id" value="<?= $role['id'] ?>">
                          <div class="modal-header users-modal-header">
                            <span class="users-modal-icon"><i class="ph ph-shield-check"></i></span>
                            <div>
                              <h5 class="modal-title">Assign Permissions</h5>
                              <small class="text-muted" style="font-size:0.78rem;">For role: <strong><?= htmlspecialchars($role['role_name']) ?></strong></small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <?php if (empty($all_permissions)): ?>
                              <div class="permission-empty">
                                No active permissions available. Add permissions first.
                              </div>
                            <?php else: ?>
                              <div class="permission-list">
                                <?php foreach ($all_permissions as $perm):
                                  $checked = isset($assigned_map[$role['id']][$perm['id']]) ? 'checked' : '';
                                ?>
                                  <div class="permission-item">
                                    <input type="checkbox"
                                           name="permission_ids[]"
                                           id="perm_<?= $role['id'] ?>_<?= $perm['id'] ?>"
                                           value="<?= $perm['id'] ?>"
                                           <?= $checked ?>>
                                    <label for="perm_<?= $role['id'] ?>_<?= $perm['id'] ?>">
                                      <?= htmlspecialchars($perm['permission_name']) ?>
                                    </label>
                                    <span class="perm-id">#<?= $perm['id'] ?></span>
                                  </div>
                                <?php endforeach; ?>
                              </div>
                            <?php endif; ?>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="users-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="users-btn-primary">
                              <i class="ph ph-check"></i> Save Permissions
                            </button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>

                  <!-- Edit Modal -->
                  <div class="modal fade" id="editRoleModal<?= $role['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content users-modal">
                        <form method="POST" action="">
                          <input type="hidden" name="action" value="edit">
                          <input type="hidden" name="role_id" value="<?= $role['id'] ?>">
                          <div class="modal-header users-modal-header">
                            <span class="users-modal-icon"><i class="ph ph-pencil-simple"></i></span>
                            <div><h5 class="modal-title">Edit Role</h5></div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <div class="mb-3">
                              <label class="form-label">Role Name</label>
                              <input type="text" name="role_name" class="form-control" value="<?= htmlspecialchars($role['role_name']) ?>" required>
                            </div>
                            <div class="mb-3">
                              <label class="form-label">Status</label>
                              <select name="status" class="form-select" required>
                                <option value="1" <?= $role['status'] == 1 ? 'selected' : '' ?>>Enable</option>
                                <option value="0" <?= $role['status'] == 0 ? 'selected' : '' ?>>Disable</option>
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
                  <div class="modal fade" id="deleteRoleModal<?= $role['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                      <div class="modal-content users-modal">
                        <form method="POST" action="">
                          <input type="hidden" name="action" value="delete">
                          <input type="hidden" name="role_id" value="<?= $role['id'] ?>">
                          <div class="modal-header users-modal-header border-0 pb-0">
                            <span class="users-modal-icon text-danger"><i class="ph ph-trash"></i></span>
                            <div><h5 class="modal-title">Delete Role</h5></div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <p class="text-muted mb-0">Are you sure you want to delete "<strong><?= htmlspecialchars($role['role_name']) ?></strong>"? This action cannot be undone.</p>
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

      <!-- Add Role Modal -->
      <div class="modal fade" id="addRoleModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content users-modal">
            <form method="POST" action="">
              <input type="hidden" name="action" value="add">
              <div class="modal-header users-modal-header">
                <span class="users-modal-icon"><i class="ph ph-plus-circle"></i></span>
                <div><h5 class="modal-title">Add New Role</h5></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Role Name</label>
                  <input type="text" name="role_name" class="form-control" placeholder="e.g. Admin, Manager, Viewer" required>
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

      const toastEl = document.querySelector('#toastContainer .toast');
      if (toastEl) {
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
      }
    });
  </script>
</body>
</html>