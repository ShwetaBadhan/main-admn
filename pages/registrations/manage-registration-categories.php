<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Registration Categories</title>
  <meta name="robots" content="noindex, nofollow">

  <?php require_once('../../inc/css.php') ?>

  <style>
    /* Force action buttons to be always visible, removing hover-only restriction */
    .users-table tbody tr .users-row-actions {
      opacity: 1 !important;
      visibility: visible !important;
    }

    .users-table tbody tr .users-row-actions .users-action {
      opacity: 1 !important;
      visibility: visible !important;
      transform: none !important;
    }
  </style>

</head>

<body>
  <?php
  require_once('../../inc/header.php');
  require_once('../../inc/mobile-menu.php');
  require_once('../../inc/sidebar.php');
  ?>

  <!-- Main Content -->
  <main class="main">
    <div class="main-content page-users">
      <!-- Page Header -->
      <div class="users-header">
        <div>
          <h1 class="users-title">Registration Categories</h1>
        </div>
        <div class="users-header-actions">
          <button class="users-btn-ghost">
            <i class="ph ph-download-simple"></i> Export
          </button>
          <button class="users-btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="ph ph-plus"></i> Add Category
          </button>
        </div>
      </div>

      <!-- Categories Card -->
      <div class="card users-card">
        <div class="table-responsive">
          <div class="card-body">
            <table id="basicDataTable" class="table align-middle users-table">
              <thead>
                <tr>
                  <th class="users-th-check">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="selectAll">
                    </div>
                  </th>
                  <th>Category Name</th>
                  
                  <th>Status</th>
                  <th>Created At</th>
                  <th class="users-th-actions">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox">
                    </div>
                  </td>
                  <td>
                    <span class="users-cell-info">
                      <span class="users-cell-name">National Delegate</span>
                      <span class="users-cell-mail">Standard access to all sessions</span>
                    </span>
                  </td>
                  
                  <td><span class="status-pill active">Active</span></td>
                  <td class="users-cell-muted">Jan 15, 2024</td>
                  <td>
                    <div class="users-row-actions">
                      <a href="#" class="users-action" title="View"><i class="ph ph-eye"></i></a>
                      <a href="#" class="users-action" title="Edit" data-bs-toggle="modal" data-bs-target="#editCategoryModal"><i class="ph ph-pencil-simple"></i></a>
                      <a href="#" class="users-action danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal"><i class="ph ph-trash"></i></a>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox">
                    </div>
                  </td>
                  <td>
                    <span class="users-cell-info">
                      <span class="users-cell-name">International Delegate</span>
                      <span class="users-cell-mail">Includes welcome kit and dinner</span>
                    </span>
                  </td>
                  
                  <td><span class="status-pill active">Active</span></td>
                  <td class="users-cell-muted">Feb 3, 2024</td>
                  <td>
                    <div class="users-row-actions">
                      <a href="#" class="users-action" title="View"><i class="ph ph-eye"></i></a>
                      <a href="#" class="users-action" title="Edit" data-bs-toggle="modal" data-bs-target="#editCategoryModal"><i class="ph ph-pencil-simple"></i></a>
                      <a href="#" class="users-action danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal"><i class="ph ph-trash"></i></a>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox">
                    </div>
                  </td>
                  <td>
                    <span class="users-cell-info">
                      <span class="users-cell-name">Student Category</span>
                      <span class="users-cell-mail">Valid student ID required</span>
                    </span>
                  </td>
                 
                  <td><span class="status-pill active">Active</span></td>
                  <td class="users-cell-muted">Mar 12, 2024</td>
                  <td>
                    <div class="users-row-actions">
                      <a href="#" class="users-action" title="View"><i class="ph ph-eye"></i></a>
                      <a href="#" class="users-action" title="Edit" data-bs-toggle="modal" data-bs-target="#editCategoryModal"><i class="ph ph-pencil-simple"></i></a>
                      <a href="#" class="users-action danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal"><i class="ph ph-trash"></i></a>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox">
                    </div>
                  </td>
                  <td>
                    <span class="users-cell-info">
                      <span class="users-cell-name">VIP Pass</span>
                      <span class="users-cell-mail">Backstage access and priority seating</span>
                    </span>
                  </td>
                  
                  <td><span class="status-pill inactive">Inactive</span></td>
                  <td class="users-cell-muted">Jan 28, 2024</td>
                  <td>
                    <div class="users-row-actions">
                      <a href="#" class="users-action" title="View"><i class="ph ph-eye"></i></a>
                      <a href="#" class="users-action" title="Edit" data-bs-toggle="modal" data-bs-target="#editCategoryModal"><i class="ph ph-pencil-simple"></i></a>
                      <a href="#" class="users-action danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal"><i class="ph ph-trash"></i></a>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Add Category Modal -->
      <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content users-modal">
            <div class="modal-header users-modal-header">
              <span class="users-modal-icon"><i class="ph ph-plus-circle"></i></span>
              <div>
                <h5 class="modal-title">Add New Category</h5>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="mb-3">
                  <label class="form-label">Registration Category Name</label>
                  <input type="text" class="form-control" placeholder="e.g. National Delegate">
                </div>
               
                <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-select">
                    <option value="">Select Status...</option>
                    <option value="1">Enable</option>
                    <option value="0">Disable</option>
                  </select>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="users-btn-ghost" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="users-btn-primary"><i class="ph ph-check"></i> Submit</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Category Modal -->
      <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content users-modal">
            <div class="modal-header users-modal-header">
              <span class="users-modal-icon"><i class="ph ph-pencil-simple"></i></span>
              <div>
                <h5 class="modal-title">Edit Category</h5>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <form>
                <div class="mb-3">
                  <label class="form-label">Registration Category Name</label>
                  <input type="text" class="form-control" value="National Delegate">
                </div>
               
                <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-select">
                    <option value="1" selected>Enable</option>
                    <option value="0">Disable</option>
                  </select>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="users-btn-ghost" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="users-btn-primary"><i class="ph ph-check"></i> Update</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Delete Category Modal -->
      <div class="modal fade" id="deleteCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
          <div class="modal-content users-modal">
            <div class="modal-header users-modal-header border-0 pb-0">
              <span class="users-modal-icon text-danger"><i class="ph ph-trash"></i></span>
              <div>
                <h5 class="modal-title">Delete Category</h5>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <p class="text-muted mb-0">Are you sure you want to delete this registration category? This action cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
              <button type="button" class="users-btn-ghost" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="users-btn-primary bg-danger border-danger"><i class="ph ph-trash"></i> Delete</button>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Footer -->
    <?php require_once('../../inc/footer.php'); ?>
  </main>

  <!-- Back to Top -->
  <a href="#" class="back-to-top">
    <i class="ph ph-arrow-up"></i>
  </a>

  <?php require_once('../../inc/js.php'); ?>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Basic DataTable
      if (document.getElementById('basicDataTable')) {
        new simpleDatatables.DataTable('#basicDataTable', {
          perPage: 5,
          perPageSelect: [5, 10, 15, 20],
          labels: {
            placeholder: 'Search categories...',
            perPage: '{select} entries per page',
            noRows: 'No categories found',
            info: 'Showing {start} to {end} of {rows} entries'
          }
        });
      }
    });
  </script>
  <script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"68c5ca450bae485a842ff76066d69420","spa":2}' crossorigin="anonymous"></script>

</body>

</html>