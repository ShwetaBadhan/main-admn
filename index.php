<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <meta name="robots" content="noindex, nofollow">
 
   <?php require_once('inc/css.php')?>

</head>

<body>
  <div class="auth-layout auth-split">
    <!-- Brand Panel (desktop only) -->
    <aside class="auth-panel">
      <a href="index.html" class="auth-panel-logo">
        <span class="auth-logo-mark"><i class="bi bi-lightning-charge-fill"></i></span>
        <span>TrendyAdmin</span>
      </a>
      <div class="auth-panel-body">
        <h2 class="auth-panel-title">Manage everything in one trendy place.</h2>
        <p class="auth-panel-text">A beautiful, fast dashboard for your users, sales, projects and more — with light & dark mode built in.</p>
        <ul class="auth-panel-list">
          <li><i class="ph ph-check-circle"></i> 90+ ready-made pages & apps</li>
          <li><i class="ph ph-check-circle"></i> Light & dark mode out of the box</li>
          <li><i class="ph ph-check-circle"></i> Fully responsive, Bootstrap 5 powered</li>
        </ul>
      </div>
      <div class="auth-panel-footer">&copy; 2026 TrendyAdmin — All Rights Reserved</div>
    </aside>

    <!-- Content Side -->
    <div class="auth-content">
      <a href="index.html" class="auth-logo">
        <span class="auth-logo-mark"><i class="bi bi-lightning-charge-fill"></i></span>
        <span>TrendyAdmin</span>
      </a>

      <div class="auth-content-inner">
        <div class="auth-card">
          <div class="auth-card-header">
            <h1 class="auth-title">Welcome back 👋</h1>
            <p class="auth-subtitle">Sign in to continue to your dashboard</p>
          </div>

          <form class="auth-form" novalidate="">
            <div class="auth-field-group">
              <label for="email" class="form-label">Email address</label>
              <div class="auth-field">
                <i class="ph ph-envelope auth-field-icon"></i>
                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required="">
              </div>
              <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>

            <div class="auth-field-group">
              <div class="auth-label-row">
                <label for="password" class="form-label">Password</label>
                <a href="auth-forgot-password.html" class="auth-link small">Forgot password?</a>
              </div>
              <div class="auth-field">
                <i class="ph ph-lock auth-field-icon"></i>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required="">
                <button class="auth-field-toggle password-toggle" type="button" tabindex="-1">
                  <i class="ph ph-eye"></i>
                </button>
              </div>
              <div class="invalid-feedback">Please enter your password.</div>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember">
              <label class="form-check-label" for="remember">Keep me signed in</label>
            </div>

            <button type="submit" class="auth-submit">Sign In <i class="ph ph-arrow-right"></i></button>

            <div class="auth-divider">
              <span>or continue with</span>
            </div>

            <div class="auth-social">
              <button type="button" class="auth-social-btn">
                <i class="ph ph-google-logo"></i> Google
              </button>
              <button type="button" class="auth-social-btn">
                <i class="ph ph-github-logo"></i> GitHub
              </button>
            </div>
          </form>

          <p class="auth-footer-text">
            Don't have an account? <a href="auth-register.html" class="auth-link">Create an account</a>
          </p>
        </div>
      </div>

      <!-- Footer -->
      <footer class="auth-footer">
        <div class="footer-copyright">
          &copy; 2026 <a href="#">TrendyAdmin</a>. All Rights Reserved.
        </div>
        <div class="footer-links">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          <a href="#">Help</a>
        </div>
        <div class="credits">
          <!-- All the links in the footer should remain intact. -->
          <!-- You can delete the links only if you purchased the pro version. -->
          <!-- Licensing information: https://bootstrapmade.com/license/ -->
          <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/trendy-admin-bootstrap-dashboard-template/ -->
          Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
        </div>
      </footer>
    </div>
  </div>


 

 <?php 
 require_once('inc/js.php')
 ?>

  <script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"68c5ca450bae485a842ff76066d69420","spa":2}' crossorigin="anonymous"></script>

</body>

</html>