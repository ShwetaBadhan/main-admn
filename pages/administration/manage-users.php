<?php
require_once __DIR__ . '/../../db/config.php';

// 2. CRUD Logic
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // --- ADD USER ---
    if ($action === 'add') {
        $user_name = trim($_POST['user_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $password  = $_POST['password'] ?? '';
        $role_id   = !empty($_POST['role_id']) ? (int)$_POST['role_id'] : null;
        $status    = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        // Validation
        $errors = [];
        if ($user_name === '') $errors[] = "Username is required.";
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
        if ($phone === '' || !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) $errors[] = "Valid phone number is required.";
        if ($password === '' || strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

        if (!empty($errors)) {
            $message = implode(' ', $errors);
            $messageType = "error";
        } else {
            try {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare(
                    "INSERT INTO users (user_name, email, phone, password, role_id, status)
                     VALUES (:user_name, :email, :phone, :password, :role_id, :status)"
                );
                $stmt->execute([
                    'user_name' => $user_name,
                    'email'     => $email,
                    'phone'     => $phone,
                    'password'  => $hashed,
                    'role_id'   => $role_id,
                    'status'    => $status,
                ]);
                $message = "User added successfully.";
                $messageType = "success";
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') { // duplicate key
                    $message = "Email already exists.";
                } else {
                    $message = "Failed to add user.";
                }
                $messageType = "error";
            }
        }
    }

    // --- EDIT USER ---
    if ($action === 'edit') {
        $id        = (int)($_POST['id'] ?? 0);
        $user_name = trim($_POST['user_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $password  = $_POST['password'] ?? '';
        $role_id   = !empty($_POST['role_id']) ? (int)$_POST['role_id'] : null;
        $status    = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        $errors = [];
        if ($user_name === '') $errors[] = "Username is required.";
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
        if ($phone === '' || !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) $errors[] = "Valid phone number is required.";

        if (!empty($errors) || $id <= 0) {
            $message = implode(' ', $errors) ?: "Invalid data provided.";
            $messageType = "error";
        } else {
            try {
                // Only update password if a new one is provided
                if ($password !== '') {
                    if (strlen($password) < 6) {
                        $message = "Password must be at least 6 characters.";
                        $messageType = "error";
                    } else {
                        $hashed = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare(
                            "UPDATE users SET user_name=:user_name, email=:email, phone=:phone,
                             password=:password, role_id=:role_id, status=:status WHERE id=:id"
                        );
                        $stmt->execute([
                            'user_name' => $user_name, 'email' => $email, 'phone' => $phone,
                            'password'  => $hashed, 'role_id' => $role_id,
                            'status'    => $status, 'id' => $id,
                        ]);
                        $message = "User updated successfully.";
                        $messageType = "success";
                    }
                } else {
                    $stmt = $pdo->prepare(
                        "UPDATE users SET user_name=:user_name, email=:email, phone=:phone,
                         role_id=:role_id, status=:status WHERE id=:id"
                    );
                    $stmt->execute([
                        'user_name' => $user_name, 'email' => $email, 'phone' => $phone,
                        'role_id'   => $role_id, 'status' => $status, 'id' => $id,
                    ]);
                    $message = "User updated successfully.";
                    $messageType = "success";
                }
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $message = "Email already in use by another user.";
                } else {
                    $message = "Failed to update user.";
                }
                $messageType = "error";
            }
        }
    }

    // --- DELETE USER ---
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $message = "User deleted successfully.";
            $messageType = "success";
        }
    }
}

// 3. Fetch Users
$stmt = $pdo->query("
    SELECT u.*, r.role_name
    FROM users u
    LEFT JOIN roles r ON r.id = u.role_id
    ORDER BY u.id DESC
");
$users = $stmt->fetchAll();

// 4. Fetch Active Roles (for dropdown)
$stmt = $pdo->query("SELECT id, role_name FROM roles WHERE status = 1 ORDER BY role_name ASC");
$roles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Users</title>
  <meta name="robots" content="noindex, nofollow">

  <?php require_once __DIR__ . '/../../inc/css.php'; ?>

  <style>
    .users-table tbody tr .users-row-actions { opacity: 1 !important; visibility: visible !important; }
    .users-table tbody tr .users-row-actions .users-action { opacity: 1 !important; visibility: visible !important; transform: none !important; }

    .toast-container { position: fixed; top: 20px; right: 20px; z-index: 1090; display: flex; flex-direction: column; gap: 10px; }
    .toast { min-width: 280px; max-width: 360px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.12); border: none; overflow: hidden; }
    .toast-header { padding: 10px 14px; font-weight: 600; font-size: 0.9rem; border-bottom: none; }
    .toast-body { padding: 12px 14px; font-size: 0.875rem; }
    .toast-success .toast-header { background-color: #e6f9ed; color: #0f5132; }
    .toast-success .toast-body  { background-color: #f0faf4; color: #0f5132; }
    .toast-error .toast-header { background-color: #fde8e8; color: #842029; }
    .toast-error .toast-body  { background-color: #fdf2f2; color: #842029; }
    .toast-icon { font-size: 1.1rem; margin-right: 6px; }
  </style>
</head>

<body>
  <?php
  require_once __DIR__ . '/../../inc/header.php';
  require_once __DIR__ . '/../../inc/mobile-menu.php';
  require_once __DIR__ . '/../../inc/sidebar.php';
  ?>

  <!-- Toast Container -->
  <div class="toast-container" id="toastContainer">
    <?php if ($message): ?>
      <div class="toast <?= $messageType === 'success' ? 'toast-success' : 'toast-error' ?>"
           role="alert" aria-live="assertive" aria-atomic="true"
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
    <div class="main-content page-users">

      <!-- Page Header -->
      <div class="roles-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div><h1 class="roles-title">Manage Users</h1></div>
        <div class="roles-header-actions">
          <button class="users-btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="ph ph-plus"></i> Add User
          </button>
        </div>
      </div>

      <!-- Users Card -->
      <div class="card roles-card">
        <div class="table-responsive">
          <div class="card-body">
            <table id="basicDataTable" class="table align-middle users-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>User Name</th>
                  <th>Email / Phone</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th>Created At</th>
                  <th class="roles-th-actions">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($users)): ?>
                  <tr><td colspan="7" class="text-center text-muted py-4">No users found. Add a new user to get started.</td></tr>
                <?php else: ?>
                  <?php foreach ($users as $index => $user):
                    $statusLabel = $user['status'] == 1 ? 'Active' : 'Inactive';
                    $statusClass = $user['status'] == 1 ? 'active' : 'inactive';
                    $formattedDate = date('M d, Y', strtotime($user['created_at']));
                    $roleName = !empty($user['role_name']) ? $user['role_name'] : '—';
                  ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td>
                      <span class="users-cell-info">
                        <span class="users-cell-name"><?= htmlspecialchars($user['user_name']) ?></span>
                      </span>
                    </td>
                    <td>
                      <span class="users-cell-info">
                        <span class="users-cell-name"><?= htmlspecialchars($user['email']) ?></span>
                        <span class="users-cell-mail"><?= htmlspecialchars($user['phone']) ?></span>
                      </span>
                    </td>
                    <td><span class="users-cell-name"><?= htmlspecialchars($roleName) ?></span></td>
                    <td><span class="status-pill <?= $statusClass ?>"><?= $statusLabel ?></span></td>
                    <td class="users-cell-muted"><?= $formattedDate ?></td>
                    <td>
                      <div class="users-row-actions" style="display: flex; gap: 8px;">
                        <a href="#" class="users-action" title="Edit" data-bs-toggle="modal" data-bs-target="#editUserModal<?= $user['id'] ?>">
                          <i class="ph ph-pencil-simple"></i>
                        </a>
                        <a href="#" class="users-action danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteUserModal<?= $user['id'] ?>">
                          <i class="ph ph-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>

                  <!-- Edit Modal (Pre-filled via PHP, No JS required) -->
                  <div class="modal fade" id="editUserModal<?= $user['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content users-modal">
                        <form method="POST" action="">
                          <input type="hidden" name="action" value="edit">
                          <input type="hidden" name="id" value="<?= $user['id'] ?>">
                          <div class="modal-header users-modal-header">
                            <span class="users-modal-icon"><i class="ph ph-pencil-simple"></i></span>
                            <div><h5 class="modal-title">Edit User</h5></div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <div class="mb-3">
                              <label class="form-label">User Name</label>
                              <input type="text" name="user_name" class="form-control" value="<?= htmlspecialchars($user['user_name']) ?>" required>
                            </div>
                            <div class="mb-3">
                              <label class="form-label">Email</label>
                              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <div class="mb-3">
                              <label class="form-label">Phone Number</label>
                              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>" required>
                            </div>
                            <div class="mb-3">
                              <label class="form-label">Password <small class="text-muted">(leave blank to keep current)</small></label>
                              <input type="password" name="password" class="form-control" placeholder="••••••••">
                            </div>
                            <div class="mb-3">
                              <label class="form-label">Role</label>
                              <select name="role_id" class="form-select">
                                <option value="">-- Select Role --</option>
                                <?php foreach ($roles as $r): ?>
                                  <option value="<?= $r['id'] ?>" <?= $user['role_id'] == $r['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($r['role_name']) ?>
                                  </option>
                                <?php endforeach; ?>
                              </select>
                            </div>
                            <div class="mb-3">
                              <label class="form-label">Status</label>
                              <select name="status" class="form-select" required>
                                <option value="1" <?= $user['status'] == 1 ? 'selected' : '' ?>>Enable</option>
                                <option value="0" <?= $user['status'] == 0 ? 'selected' : '' ?>>Disable</option>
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
                  <div class="modal fade" id="deleteUserModal<?= $user['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                      <div class="modal-content users-modal">
                        <form method="POST" action="">
                          <input type="hidden" name="action" value="delete">
                          <input type="hidden" name="id" value="<?= $user['id'] ?>">
                          <div class="modal-header users-modal-header border-0 pb-0">
                            <span class="users-modal-icon text-danger"><i class="ph ph-trash"></i></span>
                            <div><h5 class="modal-title">Delete User</h5></div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            <p class="text-muted mb-0">Are you sure you want to delete "<strong><?= htmlspecialchars($user['user_name']) ?></strong>"? This action cannot be undone.</p>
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

      <!-- Add User Modal -->
      <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content users-modal">
            <form method="POST" action="">
              <input type="hidden" name="action" value="add">
              <div class="modal-header users-modal-header">
                <span class="users-modal-icon"><i class="ph ph-plus-circle"></i></span>
                <div><h5 class="modal-title">Add New User</h5></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">User Name</label>
                  <input type="text" name="user_name" class="form-control" placeholder="e.g. John Doe" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" placeholder="e.g. john@example.com" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Phone Number</label>
                  <input type="text" name="phone" class="form-control" placeholder="e.g. +91-9876543210" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required minlength="6">
                </div>
                <div class="mb-3">
                  <label class="form-label">Role</label>
                  <select name="role_id" class="form-select">
                    <option value="">-- Select Role --</option>
                    <?php foreach ($roles as $r): ?>
                      <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['role_name']) ?></option>
                    <?php endforeach; ?>
                  </select>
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

    <?php require_once __DIR__ . '/../../inc/footer.php'; ?>
  </main>

  <a href="#" class="back-to-top"><i class="ph ph-arrow-up"></i></a>

  <?php require_once __DIR__ . '/../../inc/js.php'; ?>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      if (document.getElementById('basicDataTable')) {
        new simpleDatatables.DataTable('#basicDataTable', {
          perPage: 10,
          perPageSelect: [5, 10, 25, 50],
          labels: {
            placeholder: 'Search users...',
            perPage: '{select} entries per page',
            noRows: 'No users found',
            info: 'Showing {start} to {end} of {rows} entries'
          }
        });
      }
      const toastEl = document.querySelector('#toastContainer .toast');
      if (toastEl) { const toast = new bootstrap.Toast(toastEl); toast.show(); }
    });
  </script>
</body>
</html>