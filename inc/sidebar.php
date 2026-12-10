<?php

$envPath = __DIR__ . '../.env'; 




if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/main-admin/');
}
?>
 <!-- Sidebar -->
 <aside class="sidebar">
   <!-- Sidebar Header -->
   <div class="sidebar-header">
     <a href="<?= BASE_URL ?>dashboard.php" class="sidebar-logo">
       <span class="sidebar-logo-mark"><i class="bi bi-lightning-charge-fill"></i></span>
       <span class="sidebar-logo-text">Apapu 2027</span>
     </a>
     <button class="sidebar-close">
       <i class="ph ph-x"></i>
     </button>
   </div>

   <!-- Sidebar Navigation -->
   <nav class="sidebar-nav">
     <ul class="nav-menu">
       <li class="nav-heading"><span>Overview</span></li>

       <li class="nav-item">
         <a class="nav-link active" href="<?= BASE_URL ?>dashboard.php">
           <span class="nav-icon"><i class="ph ph-house"></i></span>
           <span class="nav-text">Dashboard</span>
         </a>
       </li>

       <li class="nav-heading"><span>Registrations</span></li>
       <!-- Accommodation -->
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-building"></i></span>
           <span class="nav-text">Registration Category</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-registration-categories.php">Manage Registration Categories</a></li>
         </ul>
       </li>

       <!-- Registration -->
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-building"></i></span>
           <span class="nav-text">Registrations</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-registration-periods.php">Registration Periods</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-registration-pricing.php">Registration Pricing</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-registration-structure.php">Registration Structure</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-registration-options.php">Workshop / Add-on Options</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-registration-discounts.php">Special Discounts</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-registrations.php">Delegate Registration</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-registration-requests.php">Registrations Edit Requests</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-trash-registration.php">Trash Box</a></li>
         </ul>

         <a class="nav-link" href="<?= BASE_URL ?>pages/registrations/manage-generate-badge.php" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-users"></i></span>
           <span class="nav-text">Generate Badge</span>
         </a>
       </li>

       <!-- Abstract -->
       <li class="nav-heading"><span>Abstract</span></li>
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-file-text"></i></span>
           <span class="nav-text">Abstract Management</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/abstracts/manage-abstract-submissions.php">Abstract Submissions</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/abstracts/manage-review-abstracts.php">My Review Queue</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/abstracts/manage-reviewer-assignments.php">Reviewer Assignments</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/abstracts/manage-abstract-categories.php">Manage Abstract Categories</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/abstracts/manage-abstract-themes.php">Manage Abstract Themes</a></li>
         </ul>
       </li>

       <!-- Accommodation -->
       <li class="nav-heading"><span>Accommodation</span></li>
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-bed"></i></span>
           <span class="nav-text">Accommodation</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/accommodations/manage-accommodation-pricing.php">Accommodation Pricing</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/accommodations/manage-accommodation-room-types.php">Accommodation Room Types</a></li>
         </ul>
       </li>

       <!-- Gifts -->
       <li class="nav-heading"><span>Gift Distributions</span></li>
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-gift"></i></span>
           <span class="nav-text">Gift Management</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/gifts/manage-gift-rules.php">Gift Rules</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/gifts/manage-distribute-gifts.php">Gift Distributions</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/gifts/manage-gift-reports.php">Gift Reports</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/gifts/manage-manual-gift-distribution.php">Manual Gift Distributions</a></li>
         </ul>
       </li>

       <!-- Lunch -->
       <li class="nav-heading"><span>Lunch Distributions</span></li>
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-bowl-food"></i></span>
           <span class="nav-text">Lunch Management</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/lunch/manage-lunch-distribution.php">Lunch Distributions</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/lunch/manage-lunch-reports.php">Lunch Reports</a></li>
         </ul>
       </li>

       <!-- Invoice -->
       <li class="nav-heading"><span>Invoices</span></li>
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-receipt"></i></span>
           <span class="nav-text">Invoice Management</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/invoices/manage-invoice-setup.php">Invoice Setup</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/invoices/create-invoice.php">Create Invoice / Receipt</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/invoices/manage-invoices.php">Invoice History</a></li>
         </ul>
       </li>

       <!-- Communications -->
       <li class="nav-heading"><span>Communications</span></li>
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-envelope"></i></span>
           <span class="nav-text">Communication Management</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/mail/manage-mail-template.php">Manage Mail Template</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/mail/manage-campaign.php">Manage Campaign</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/mail/manage-email-logs.php">Mail Logs</a></li>
         </ul>
       </li>

       <!-- CRM / Content -->
       <li class="nav-heading"><span>CRM</span></li>
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-files"></i></span>
           <span class="nav-text">Content Management</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-welcome-message.php">Welcome Message</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-president-message.php">President Message</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-popup.php">Manage Popup</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-board-members.php">Manage Board Members</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-scientific-committee.php">Manage Scientific Committee</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-abstract-guidelines.php">Manage Abstract Guidelines</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-scientific-program.php">Manage Scientific Program</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-venue.php">Manage Venue</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-host-city.php">Manage Host City</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-important-dates.php">Manage Important Dates</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/content/manage-brochure.php">Manage Brochure</a></li>
         </ul>
       </li>

       <!-- Administration -->
       <li class="nav-heading"><span>Administration</span></li>
       <li class="nav-item">
         <a class="nav-link" href="<?= BASE_URL ?>pages/administration/manage-users.php">
           <span class="nav-icon"><i class="ph ph-users"></i></span>
           <span class="nav-text">Users</span>
         </a>
       </li>
       <li class="nav-item">
         <a class="nav-link" href="<?= BASE_URL ?>pages/administration/manage-roles.php">
           <span class="nav-icon"><i class="ph ph-shield-check"></i></span>
           <span class="nav-text">Roles</span>
         </a>
       </li>
       <li class="nav-item">
         <a class="nav-link" href="<?= BASE_URL ?>pages/administration/manage-permissions.php">
           <span class="nav-icon"><i class="ph ph-shield-check"></i></span>
           <span class="nav-text">Permissions</span>
         </a>
       </li>

       <!-- Settings -->
       <li class="nav-heading"><span>Settings</span></li>
       <li class="nav-item has-submenu ">
         <a class="nav-link" href="#" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-gear"></i></span>
           <span class="nav-text">Settings</span>
           <i class="ph ph-caret-right nav-arrow"></i>
         </a>
         <ul class="nav-submenu ">
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/settings/manage-general-settings.php">General Settings</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/settings/manage-event-settings.php">Event Settings</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/settings/manage-system-settings.php">System Settings</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/settings/manage-menu.php">Menu Settings</a></li>
           <li><a class="nav-link" href="<?= BASE_URL ?>pages/settings/manage-submenu.php">Sub Menu Settings</a></li>
         </ul>
       </li>

       <li class="nav-item">
         <a class="nav-link" href="<?= BASE_URL ?>pages/settings/change-password.php" aria-expanded="false">
           <span class="nav-icon"><i class="ph ph-lock-key"></i></span>
           <span class="nav-text">Change Password</span>
         </a>
       </li>

     </ul>
   </nav>

   <!-- Sidebar Footer - User Card -->
   <div class="sidebar-footer">
     <div class="sidebar-user">
       <a href="<?= BASE_URL ?>profile.html" class="sidebar-user-link">
         <span class="sidebar-user-avatar">
           <img src="<?= BASE_URL ?>assets/img/profile-img.webp" alt="User">
           <span class="sidebar-user-status"></span>
         </span>
         <span class="sidebar-user-info">
           <span class="sidebar-user-name">John Doe</span>
           <span class="sidebar-user-role">Administrator</span>
         </span>
       </a>
       <div class="sidebar-user-actions">
         <a href="<?= BASE_URL ?>settings.html" class="sidebar-user-action" title="Settings">
           <i class="ph ph-gear"></i>
         </a>
         <a href="<?= BASE_URL ?>auth-login.html" class="sidebar-user-action sidebar-user-logout" title="Logout">
           <i class="ph ph-sign-out"></i>
         </a>
       </div>
     </div>
   </div>
 </aside>

 <!-- Sidebar Overlay (Mobile) -->
 <div class="sidebar-overlay"></div>