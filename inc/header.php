 <!-- Header -->
  <header class="header">
    <div class="header-inner">
      <!-- Header Left -->
      <div class="header-left">
        <button class="sidebar-toggle" title="Toggle Sidebar">
          <i class="ph ph-list"></i>
        </button>
        <a href="index.html" class="header-logo">
          <span class="header-logo-mark"><i class="bi bi-lightning-charge-fill"></i></span>
          <span class="header-logo-text">TrendyAdmin</span>
        </a>

        <!-- Apps Quick Access -->
        <div class="header-action dropdown apps-dropdown">
          <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Quick Access">
            <i class="ph ph-dots-nine"></i>
          </button>
          <div class="dropdown-menu">
            <div class="apps-menu-header">
              <h6>Quick Access</h6>
              <span>Jump straight into an app</span>
            </div>
            <div class="apps-grid">
              <a href="apps-chat.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-chat-circle-dots"></i></span>
                <span>Chat</span>
              </a>
              <a href="apps-email.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-envelope"></i></span>
                <span>Email</span>
              </a>
              <a href="apps-calendar.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-calendar-blank"></i></span>
                <span>Calendar</span>
              </a>
              <a href="apps-kanban.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-kanban"></i></span>
                <span>Kanban</span>
              </a>
              <a href="apps-file-manager.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-folder-open"></i></span>
                <span>Files</span>
              </a>
              <a href="apps-todo.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-check-square"></i></span>
                <span>Todo</span>
              </a>
              <a href="apps-contacts.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-address-book"></i></span>
                <span>Contacts</span>
              </a>
              <a href="apps-support.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-headset"></i></span>
                <span>Support</span>
              </a>
              <a href="invoice-list.html" class="apps-grid-item">
                <span class="apps-grid-icon"><i class="ph ph-receipt"></i></span>
                <span>Invoices</span>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Header Search (Desktop) -->
      <div class="header-search">
        <form class="search-form" action="search-results.html" method="GET">
          <button type="submit"><i class="ph ph-magnifying-glass"></i></button>
          <input type="search" name="q" placeholder="Search anything..." autocomplete="off">
          <span class="search-hint">⌘K</span>
        </form>
      </div>

      <!-- Header Right -->
      <div class="header-right">
        <!-- Desktop Actions (hidden on mobile, shown in mobile menu) -->
        <div class="header-actions-desktop">
          <!-- Quick Create -->
          <div class="dropdown create-dropdown">
            <button class="create-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ph ph-plus"></i>
              <span>Create</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end create-menu">
              <a class="dropdown-item" href="apps-kanban.html">
                <span class="create-item-icon"><i class="ph ph-kanban"></i></span>
                <span class="create-item-text">
                  <span class="create-item-title">New Project</span>
                  <span class="create-item-sub">Start a kanban board</span>
                </span>
              </a>
              <a class="dropdown-item" href="apps-todo.html">
                <span class="create-item-icon"><i class="ph ph-check-square"></i></span>
                <span class="create-item-text">
                  <span class="create-item-title">New Task</span>
                  <span class="create-item-sub">Add to your todo list</span>
                </span>
              </a>
              <a class="dropdown-item" href="apps-contacts.html">
                <span class="create-item-icon"><i class="ph ph-user-plus"></i></span>
                <span class="create-item-text">
                  <span class="create-item-title">New Contact</span>
                  <span class="create-item-sub">Save a new person</span>
                </span>
              </a>
              <a class="dropdown-item" href="invoice-list.html">
                <span class="create-item-icon"><i class="ph ph-receipt"></i></span>
                <span class="create-item-text">
                  <span class="create-item-title">New Invoice</span>
                  <span class="create-item-sub">Bill a customer</span>
                </span>
              </a>
            </div>
          </div>

          <div class="header-divider"></div>

          <!-- Theme Toggle -->
          <button class="header-action theme-toggle" title="Toggle Theme">
            <i class="ph ph-moon icon-dark"></i>
            <i class="ph ph-sun icon-light"></i>
          </button>

          <!-- Fullscreen Toggle -->
          <button class="header-action fullscreen-toggle" onclick="toggleFullscreen()" title="Fullscreen">
            <i class="ph ph-arrows-out icon-enter"></i>
            <i class="ph ph-arrows-in icon-exit"></i>
          </button>

          <!-- Messages -->
          <div class="header-action dropdown messages-dropdown">
            <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Messages">
              <i class="ph ph-chat-teardrop-text"></i>
              <span class="badge">2</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <div class="messages-header">
                <h6>Messages</h6>
                <a href="apps-chat.html">View all</a>
              </div>
              <div class="messages-list">
                <a href="apps-chat.html" class="message-item unread">
                  <span class="message-avatar">
                    <img src="assets/img/avatars/avatar-2.webp" alt="Sarah Johnson">
                    <span class="message-status"></span>
                  </span>
                  <span class="message-content">
                    <span class="message-name">Sarah Johnson</span>
                    <span class="message-text">The new dashboard mockups look amazing! 🔥</span>
                  </span>
                  <span class="message-time">2m</span>
                </a>
                <a href="apps-chat.html" class="message-item unread">
                  <span class="message-avatar">
                    <img src="assets/img/avatars/avatar-3.webp" alt="Mike Chen">
                  </span>
                  <span class="message-content">
                    <span class="message-name">Mike Chen</span>
                    <span class="message-text">Can you review my PR when you get a chance?</span>
                  </span>
                  <span class="message-time">1h</span>
                </a>
                <a href="apps-chat.html" class="message-item">
                  <span class="message-avatar">
                    <img src="assets/img/avatars/avatar-4.webp" alt="Emma Davis">
                  </span>
                  <span class="message-content">
                    <span class="message-name">Emma Davis</span>
                    <span class="message-text">Meeting moved to 3pm tomorrow</span>
                  </span>
                  <span class="message-time">3h</span>
                </a>
              </div>
              <div class="messages-footer">
                <a href="apps-chat.html">Open chat <i class="ph ph-arrow-right"></i></a>
              </div>
            </div>
          </div>

          <!-- Notifications -->
          <div class="header-action dropdown notification-dropdown">
            <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
              <i class="ph ph-bell"></i>
              <span class="badge">3</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <div class="notification-header">
                <h6>You have 3 new notifications</h6>
                <a href="#" class="notification-mark-read" data-notification-action="mark-all-read" title="Mark all as read">
                  <i class="ph ph-checks"></i>
                </a>
              </div>
              <div class="notification-list">
                <div class="notification-item unread">
                  <span class="notification-icon success">
                    <i class="ph ph-check-circle"></i>
                  </span>
                  <span class="notification-content">
                    <span class="notification-title">Order Completed</span>
                    <span class="notification-text">Your order #12345 has been delivered</span>
                  </span>
                  <span class="notification-meta">
                    <span class="notification-time">5m</span>
                    <span class="notification-dot"></span>
                  </span>
                </div>
                <div class="notification-item unread">
                  <span class="notification-icon warning">
                    <i class="ph ph-warning"></i>
                  </span>
                  <span class="notification-content">
                    <span class="notification-title">Low Storage</span>
                    <span class="notification-text">Server storage is running low (85% used)</span>
                  </span>
                  <span class="notification-meta">
                    <span class="notification-time">1h</span>
                    <span class="notification-dot"></span>
                  </span>
                </div>
                <div class="notification-item">
                  <span class="notification-icon info">
                    <i class="ph ph-info"></i>
                  </span>
                  <span class="notification-content">
                    <span class="notification-title">New Feature</span>
                    <span class="notification-text">Dark mode is now available</span>
                  </span>
                  <span class="notification-meta">
                    <span class="notification-time">2h</span>
                    <span class="notification-dot"></span>
                  </span>
                </div>
              </div>
              <div class="notification-footer">
                <a href="notifications.html">View all</a>
                <a href="settings.html">Settings</a>
              </div>
            </div>
          </div>

          <div class="header-divider"></div>

          <!-- User Dropdown -->
          <div class="header-action dropdown user-dropdown">
            <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="assets/img/profile-img.webp" alt="User" class="avatar">
              <span class="user-name">John Doe</span>
              <i class="ph ph-caret-down user-caret"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <div class="user-menu-card">
                <span class="user-menu-avatar">
                  <img src="assets/img/profile-img.webp" alt="User">
                </span>
                <span class="user-menu-name">John Doe</span>
                <span class="user-menu-mail"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="f2989d9a9cb28680979c968b93969f9b9cdc919d9f">[email&#160;protected]</a></span>
                <span class="user-menu-role">Administrator</span>
              </div>
              <div class="user-menu-body">
                <a class="dropdown-item" href="profile.html">
                  <span class="user-menu-item-icon"><i class="ph ph-user"></i></span>
                  My Profile
                  <i class="ph ph-caret-right user-menu-item-caret"></i>
                </a>
                <a class="dropdown-item" href="settings.html">
                  <span class="user-menu-item-icon"><i class="ph ph-gear"></i></span>
                  Settings
                  <i class="ph ph-caret-right user-menu-item-caret"></i>
                </a>
                <a class="dropdown-item" href="activity.html">
                  <span class="user-menu-item-icon"><i class="ph ph-pulse"></i></span>
                  Activity Log
                  <i class="ph ph-caret-right user-menu-item-caret"></i>
                </a>
                <a class="dropdown-item" href="invoice-list.html">
                  <span class="user-menu-item-icon"><i class="ph ph-receipt"></i></span>
                  Billing
                  <i class="ph ph-caret-right user-menu-item-caret"></i>
                </a>
              </div>
              <div class="user-menu-footer">
                <a href="auth-login.html" class="user-menu-signout">
                  <i class="ph ph-sign-out"></i> Sign Out
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Mobile Actions (visible only on mobile) -->
        <div class="header-actions-mobile">
          <!-- Search Toggle (Mobile) -->
          <button class="header-action search-toggle" title="Search">
            <i class="ph ph-magnifying-glass"></i>
          </button>

          <!-- Mobile Menu Toggle -->
          <button class="header-action mobile-menu-toggle" title="More">
            <i class="ph ph-dots-three-vertical"></i>
          </button>
        </div>
      </div>
    </div>
  </header>