
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <meta name="robots" content="noindex, nofollow">

  <?php require_once('inc/css.php')?>

 </head>

<body>
 <?php
 require_once('inc/header.php');
 require_once('inc/mobile-menu.php');
 require_once('inc/sidebar.php');
 ?>

  

 
 

  <!-- Main Content -->
  <main class="main">
    <div class="main-content page-dashboard-crm">
      <!-- Page Head -->
      <div class="crm-head">
        <div>
          <h1 class="crm-head-title">CRM Dashboard</h1>
          <p class="crm-head-subtitle">Pipeline health, deals and team activity at a glance.</p>
        </div>
        <div class="crm-head-actions">
          <button type="button" class="crm-btn-ghost">
            <i class="ph ph-funnel"></i> Filter <i class="ph ph-caret-down"></i>
          </button>
          <button type="button" class="crm-btn-gradient">
            <i class="ph ph-plus"></i> Add Deal
          </button>
        </div>
      </div>

      <!-- KPI Row -->
      <div class="crm-kpis">
        <div class="crm-kpi">
          <span class="crm-kpi-tile tile-accent"><i class="ph ph-users"></i></span>
          <div class="crm-kpi-meta">
            <span class="crm-kpi-value">2,847</span>
            <span class="crm-kpi-label">Total Leads</span>
          </div>
          <span class="crm-kpi-trend up"><i class="ph ph-trend-up"></i> 12.5%</span>
        </div>
        <div class="crm-kpi">
          <span class="crm-kpi-tile tile-info"><i class="ph ph-seal-check"></i></span>
          <div class="crm-kpi-meta">
            <span class="crm-kpi-value">486</span>
            <span class="crm-kpi-label">Qualified</span>
          </div>
          <span class="crm-kpi-trend down"><i class="ph ph-trend-down"></i> 2.1%</span>
        </div>
        <div class="crm-kpi">
          <span class="crm-kpi-tile tile-success"><i class="ph ph-trophy"></i></span>
          <div class="crm-kpi-meta">
            <span class="crm-kpi-value">156</span>
            <span class="crm-kpi-label">Deals Won</span>
          </div>
          <span class="crm-kpi-trend up"><i class="ph ph-trend-up"></i> 8.3%</span>
        </div>
        <div class="crm-kpi">
          <span class="crm-kpi-tile tile-warning"><i class="ph ph-currency-circle-dollar"></i></span>
          <div class="crm-kpi-meta">
            <span class="crm-kpi-value">$1.2M</span>
            <span class="crm-kpi-label">Revenue</span>
          </div>
          <span class="crm-kpi-trend up"><i class="ph ph-trend-up"></i> 15.2%</span>
        </div>
      </div>

      <!-- Pipeline Board Strip -->
      <div class="crm-pipeline">
        <div class="crm-stage stage-accent">
          <div class="crm-stage-top">
            <span class="crm-stage-name">Lead</span>
            <span class="crm-stage-count">45</span>
          </div>
          <div class="crm-stage-value">$180,000</div>
          <div class="crm-stage-bar"><span style="width: 15%"></span></div>
          <span class="crm-stage-share">15% of pipeline</span>
        </div>
        <div class="crm-stage stage-info">
          <div class="crm-stage-top">
            <span class="crm-stage-name">Qualified</span>
            <span class="crm-stage-count">32</span>
          </div>
          <div class="crm-stage-value">$256,000</div>
          <div class="crm-stage-bar"><span style="width: 21%"></span></div>
          <span class="crm-stage-share">21% of pipeline</span>
        </div>
        <div class="crm-stage stage-warning">
          <div class="crm-stage-top">
            <span class="crm-stage-name">Proposal</span>
            <span class="crm-stage-count">18</span>
          </div>
          <div class="crm-stage-value">$324,000</div>
          <div class="crm-stage-bar"><span style="width: 26%"></span></div>
          <span class="crm-stage-share">26% of pipeline</span>
        </div>
        <div class="crm-stage stage-danger">
          <div class="crm-stage-top">
            <span class="crm-stage-name">Negotiation</span>
            <span class="crm-stage-count">12</span>
          </div>
          <div class="crm-stage-value">$288,000</div>
          <div class="crm-stage-bar"><span style="width: 23%"></span></div>
          <span class="crm-stage-share">23% of pipeline</span>
        </div>
        <div class="crm-stage stage-success">
          <div class="crm-stage-top">
            <span class="crm-stage-name">Won</span>
            <span class="crm-stage-count">8</span>
          </div>
          <div class="crm-stage-value">$192,000</div>
          <div class="crm-stage-bar"><span style="width: 15%"></span></div>
          <span class="crm-stage-share">15% of pipeline</span>
        </div>
      </div>

      <!-- Main Row: Deals table + side column -->
      <div class="crm-main">
        <div class="card crm-deals-card">
          <div class="dash-card-header">
            <div>
              <h5 class="dash-card-title">Deals</h5>
              <span class="dash-card-subtitle">Open opportunities across the team</span>
            </div>
            <div class="crm-stack">
              <img src="assets/img/avatars/avatar-5.webp" alt="Alex Johnson">
              <img src="assets/img/avatars/avatar-6.webp" alt="Sarah Williams">
              <img src="assets/img/avatars/avatar-7.webp" alt="Mike Thompson">
              <span class="crm-stack-more">+2</span>
            </div>
          </div>
          <div class="card-body">
            <div class="crm-table-wrap">
              <table class="crm-table">
                <thead>
                  <tr>
                    <th>Deal</th>
                    <th>Company</th>
                    <th>Owner</th>
                    <th>Value</th>
                    <th>Stage</th>
                    <th>Close Date</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><span class="crm-deal-name">Enterprise License</span></td>
                    <td>
                      <div class="crm-co">
                        <span class="crm-co-tile tile-accent">TC</span>
                        <span class="crm-co-name">TechCorp Inc.</span>
                      </div>
                    </td>
                    <td>
                      <div class="crm-owner">
                        <img src="assets/img/avatars/avatar-5.webp" alt="Alex Johnson">
                        <span>Alex J.</span>
                      </div>
                    </td>
                    <td><span class="crm-deal-value">$45,000</span></td>
                    <td><span class="crm-pill pill-success"><span class="crm-pill-dot"></span> Won</span></td>
                    <td class="crm-deal-date">Jan 18</td>
                  </tr>
                  <tr>
                    <td><span class="crm-deal-name">Cloud Migration</span></td>
                    <td>
                      <div class="crm-co">
                        <span class="crm-co-tile tile-info">GS</span>
                        <span class="crm-co-name">Global Solutions</span>
                      </div>
                    </td>
                    <td>
                      <div class="crm-owner">
                        <img src="assets/img/avatars/avatar-6.webp" alt="Sarah Williams">
                        <span>Sarah W.</span>
                      </div>
                    </td>
                    <td><span class="crm-deal-value">$32,500</span></td>
                    <td><span class="crm-pill pill-accent"><span class="crm-pill-dot"></span> Negotiation</span></td>
                    <td class="crm-deal-date">Jan 24</td>
                  </tr>
                  <tr>
                    <td><span class="crm-deal-name">Platform Upgrade</span></td>
                    <td>
                      <div class="crm-co">
                        <span class="crm-co-tile tile-warning">SX</span>
                        <span class="crm-co-name">StartupXYZ</span>
                      </div>
                    </td>
                    <td>
                      <div class="crm-owner">
                        <img src="assets/img/avatars/avatar-7.webp" alt="Mike Thompson">
                        <span>Mike T.</span>
                      </div>
                    </td>
                    <td><span class="crm-deal-value">$18,750</span></td>
                    <td><span class="crm-pill pill-warning"><span class="crm-pill-dot"></span> Proposal</span></td>
                    <td class="crm-deal-date">Jan 29</td>
                  </tr>
                  <tr>
                    <td><span class="crm-deal-name">Annual Renewal</span></td>
                    <td>
                      <div class="crm-co">
                        <span class="crm-co-tile tile-success">EC</span>
                        <span class="crm-co-name">Enterprise Co.</span>
                      </div>
                    </td>
                    <td>
                      <div class="crm-owner">
                        <img src="assets/img/avatars/avatar-8.webp" alt="Emily Davis">
                        <span>Emily D.</span>
                      </div>
                    </td>
                    <td><span class="crm-deal-value">$67,200</span></td>
                    <td><span class="crm-pill pill-accent"><span class="crm-pill-dot"></span> Negotiation</span></td>
                    <td class="crm-deal-date">Feb 02</td>
                  </tr>
                  <tr>
                    <td><span class="crm-deal-name">Support Contract</span></td>
                    <td>
                      <div class="crm-co">
                        <span class="crm-co-tile tile-danger">DF</span>
                        <span class="crm-co-name">DataFlow Ltd.</span>
                      </div>
                    </td>
                    <td>
                      <div class="crm-owner">
                        <img src="assets/img/avatars/avatar-9.webp" alt="Chris Lee">
                        <span>Chris L.</span>
                      </div>
                    </td>
                    <td><span class="crm-deal-value">$24,800</span></td>
                    <td><span class="crm-pill pill-danger"><span class="crm-pill-dot"></span> Lost</span></td>
                    <td class="crm-deal-date">Jan 15</td>
                  </tr>
                  <tr>
                    <td><span class="crm-deal-name">Onboarding Suite</span></td>
                    <td>
                      <div class="crm-co">
                        <span class="crm-co-tile tile-accent">NL</span>
                        <span class="crm-co-name">NovaLabs</span>
                      </div>
                    </td>
                    <td>
                      <div class="crm-owner">
                        <img src="assets/img/avatars/avatar-5.webp" alt="Alex Johnson">
                        <span>Alex J.</span>
                      </div>
                    </td>
                    <td><span class="crm-deal-value">$12,400</span></td>
                    <td><span class="crm-pill pill-info"><span class="crm-pill-dot"></span> Qualified</span></td>
                    <td class="crm-deal-date">Feb 08</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="crm-side">
          <!-- Recent Contacts -->
          <div class="card">
            <div class="dash-card-header">
              <div>
                <h5 class="dash-card-title">Recent Contacts</h5>
                <span class="dash-card-subtitle">Latest people you talked to</span>
              </div>
              <a href="apps-contacts.html" class="dash-link">View all <i class="ph ph-arrow-right"></i></a>
            </div>
            <div class="card-body">
              <div class="crm-contact">
                <img src="assets/img/avatars/avatar-1.webp" alt="Amanda Chen" class="crm-contact-avatar">
                <div class="crm-contact-info">
                  <span class="crm-contact-name">Amanda Chen</span>
                  <span class="crm-contact-company">TechCorp Inc. &bull; $125,000</span>
                </div>
                <div class="crm-contact-actions">
                  <button type="button" class="crm-icon-btn" title="Email"><i class="ph ph-envelope"></i></button>
                  <button type="button" class="crm-icon-btn" title="Call"><i class="ph ph-phone"></i></button>
                </div>
              </div>
              <div class="crm-contact">
                <img src="assets/img/avatars/avatar-2.webp" alt="Robert Kim" class="crm-contact-avatar">
                <div class="crm-contact-info">
                  <span class="crm-contact-name">Robert Kim</span>
                  <span class="crm-contact-company">Global Solutions &bull; $89,500</span>
                </div>
                <div class="crm-contact-actions">
                  <button type="button" class="crm-icon-btn" title="Email"><i class="ph ph-envelope"></i></button>
                  <button type="button" class="crm-icon-btn" title="Call"><i class="ph ph-phone"></i></button>
                </div>
              </div>
              <div class="crm-contact">
                <img src="assets/img/avatars/avatar-3.webp" alt="Jessica Taylor" class="crm-contact-avatar">
                <div class="crm-contact-info">
                  <span class="crm-contact-name">Jessica Taylor</span>
                  <span class="crm-contact-company">Enterprise Co. &bull; $156,200</span>
                </div>
                <div class="crm-contact-actions">
                  <button type="button" class="crm-icon-btn" title="Email"><i class="ph ph-envelope"></i></button>
                  <button type="button" class="crm-icon-btn" title="Call"><i class="ph ph-phone"></i></button>
                </div>
              </div>
              <div class="crm-contact">
                <img src="assets/img/avatars/avatar-4.webp" alt="David Martinez" class="crm-contact-avatar">
                <div class="crm-contact-info">
                  <span class="crm-contact-name">David Martinez</span>
                  <span class="crm-contact-company">StartupXYZ &bull; $42,000</span>
                </div>
                <div class="crm-contact-actions">
                  <button type="button" class="crm-icon-btn" title="Email"><i class="ph ph-envelope"></i></button>
                  <button type="button" class="crm-icon-btn" title="Call"><i class="ph ph-phone"></i></button>
                </div>
              </div>
            </div>
          </div>

          <!-- Tasks Today -->
          <div class="card">
            <div class="dash-card-header">
              <div>
                <h5 class="dash-card-title">Tasks Today</h5>
                <span class="dash-card-subtitle">2 of 5 completed</span>
              </div>
              <a href="apps-todo.html" class="dash-link">Add task <i class="ph ph-plus"></i></a>
            </div>
            <div class="card-body">
              <label class="crm-task">
                <input type="checkbox" class="crm-task-input" checked="">
                <span class="crm-task-box"><i class="ph ph-check"></i></span>
                <span class="crm-task-body">
                  <span class="crm-task-title">Update CRM records</span>
                  <span class="crm-task-time"><i class="ph ph-clock"></i> 9:00 AM</span>
                </span>
                <span class="crm-task-flag flag-low">Low</span>
              </label>
              <label class="crm-task">
                <input type="checkbox" class="crm-task-input" checked="">
                <span class="crm-task-box"><i class="ph ph-check"></i></span>
                <span class="crm-task-body">
                  <span class="crm-task-title">Review contract with Enterprise Co.</span>
                  <span class="crm-task-time"><i class="ph ph-clock"></i> 11:00 AM</span>
                </span>
                <span class="crm-task-flag flag-high">High</span>
              </label>
              <label class="crm-task">
                <input type="checkbox" class="crm-task-input">
                <span class="crm-task-box"><i class="ph ph-check"></i></span>
                <span class="crm-task-body">
                  <span class="crm-task-title">Follow up with TechCorp</span>
                  <span class="crm-task-time"><i class="ph ph-clock"></i> 2:00 PM</span>
                </span>
                <span class="crm-task-flag flag-high">High</span>
              </label>
              <label class="crm-task">
                <input type="checkbox" class="crm-task-input">
                <span class="crm-task-box"><i class="ph ph-check"></i></span>
                <span class="crm-task-body">
                  <span class="crm-task-title">Send proposal to Global Solutions</span>
                  <span class="crm-task-time"><i class="ph ph-clock"></i> 4:30 PM</span>
                </span>
                <span class="crm-task-flag flag-medium">Medium</span>
              </label>
              <label class="crm-task">
                <input type="checkbox" class="crm-task-input">
                <span class="crm-task-box"><i class="ph ph-check"></i></span>
                <span class="crm-task-body">
                  <span class="crm-task-title">Schedule demo for StartupXYZ</span>
                  <span class="crm-task-time"><i class="ph ph-clock"></i> 5:00 PM</span>
                </span>
                <span class="crm-task-flag flag-low">Low</span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Row: Lead Sources donut + Revenue Trend -->
      <div class="crm-bottom">
        <div class="card">
          <div class="dash-card-header">
            <div>
              <h5 class="dash-card-title">Lead Sources</h5>
              <span class="dash-card-subtitle">Where deals come from</span>
            </div>
          </div>
          <div class="card-body">
            <div class="chart-container" id="leadSourcesChart"></div>
            <div class="crm-legend">
              <div class="crm-legend-item">
                <span class="crm-legend-dot dot-accent"></span>
                <span class="crm-legend-label">Direct</span>
                <span class="crm-legend-value">35%</span>
              </div>
              <div class="crm-legend-item">
                <span class="crm-legend-dot dot-success"></span>
                <span class="crm-legend-label">Referral</span>
                <span class="crm-legend-value">28%</span>
              </div>
              <div class="crm-legend-item">
                <span class="crm-legend-dot dot-warning"></span>
                <span class="crm-legend-label">Website</span>
                <span class="crm-legend-value">22%</span>
              </div>
              <div class="crm-legend-item">
                <span class="crm-legend-dot dot-info"></span>
                <span class="crm-legend-label">Social</span>
                <span class="crm-legend-value">15%</span>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="dash-card-header">
            <div>
              <h5 class="dash-card-title">Revenue Trend</h5>
              <span class="dash-card-subtitle">Closed revenue vs target</span>
            </div>
            <div class="crm-seg" role="group" aria-label="Revenue range">
              <button type="button" class="crm-seg-btn active" data-range="monthly">Monthly</button>
              <button type="button" class="crm-seg-btn" data-range="quarterly">Quarterly</button>
              <button type="button" class="crm-seg-btn" data-range="yearly">Yearly</button>
            </div>
          </div>
          <div class="card-body">
            <div class="chart-container" id="revenueTrendChart"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
   <?php
   require_once('inc/footer.php')
   ?>
  </main>

  <!-- Back to Top -->
  <a href="#" class="back-to-top">
    <i class="ph ph-arrow-up"></i>
  </a>

 <?php 
 require_once('inc/js.php')
 ?>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const styles = getComputedStyle(document.documentElement);
      const accentColor = styles.getPropertyValue('--accent-color').trim();
      const dangerColor = styles.getPropertyValue('--danger-color').trim();
      const successColor = styles.getPropertyValue('--success-color').trim();
      const borderColor = styles.getPropertyValue('--border-color').trim();
      const mutedColor = styles.getPropertyValue('--muted-color').trim();
      const headingColor = styles.getPropertyValue('--heading-color').trim();
      // Datasets for the segmented range toggle
      const ranges = {
        week: {
          categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
          revenue: [1150, 980, 1420, 1280, 1690, 2100, 1840],
          expenses: [620, 540, 760, 700, 820, 980, 890]
        },
        month: {
          categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          revenue: [4200, 5800, 4900, 6200, 5100, 7400, 6800, 8100, 7200, 9500, 8900, 10200],
          expenses: [2800, 3200, 2900, 3400, 3100, 3800, 3500, 4200, 3900, 4800, 4200, 5100]
        },
        year: {
          categories: ['2020', '2021', '2022', '2023', '2024', '2025', '2026'],
          revenue: [28000, 41000, 52000, 61000, 74000, 89000, 96000],
          expenses: [19000, 26000, 30000, 34000, 41000, 47000, 52000]
        }
      };
      // Revenue Chart
      const revenueOptions = {
        series: [{
            name: 'Revenue',
            data: ranges.month.revenue
          },
          {
            name: 'Expenses',
            data: ranges.month.expenses
          }
        ],
        chart: {
          type: 'area',
          height: 310,
          fontFamily: 'inherit',
          toolbar: {
            show: false
          },
          zoom: {
            enabled: false
          }
        },
        colors: [accentColor, dangerColor],
        dataLabels: {
          enabled: false
        },
        stroke: {
          curve: 'smooth',
          width: 3
        },
        fill: {
          type: 'gradient',
          gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.35,
            opacityTo: 0.02,
            stops: [0, 90, 100]
          }
        },
        xaxis: {
          categories: ranges.month.categories,
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          labels: {
            style: {
              colors: mutedColor,
              fontSize: '12px'
            }
          }
        },
        yaxis: {
          labels: {
            style: {
              colors: mutedColor,
              fontSize: '12px'
            },
            formatter: function(value) {
              return '$' + (value / 1000).toFixed(value >= 10000 ? 0 : 1) + 'k';
            }
          }
        },
        grid: {
          borderColor: borderColor,
          strokeDashArray: 4,
          xaxis: {
            lines: {
              show: false
            }
          }
        },
        legend: {
          position: 'top',
          horizontalAlign: 'right',
          fontSize: '13px',
          markers: {
            width: 10,
            height: 10,
            radius: 10
          },
          itemMargin: {
            horizontal: 12
          }
        },
        tooltip: {
          y: {
            formatter: function(value) {
              return '$' + value.toLocaleString();
            }
          }
        }
      };
      const revenueChart = new ApexCharts(document.querySelector('#revenueChart'), revenueOptions);
      revenueChart.render();
      // Segmented range toggle
      const segButtons = document.querySelectorAll('.dash-seg-btn');
      segButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
          segButtons.forEach(function(b) {
            b.classList.remove('active');
          });
          this.classList.add('active');
          const range = ranges[this.dataset.range];
          revenueChart.updateOptions({
            xaxis: {
              categories: range.categories
            }
          });
          revenueChart.updateSeries([{
              name: 'Revenue',
              data: range.revenue
            },
            {
              name: 'Expenses',
              data: range.expenses
            }
          ]);
        });
      });
      // Sales Goal Radial Chart
      const goalOptions = {
        series: [78],
        chart: {
          type: 'radialBar',
          height: 240,
          fontFamily: 'inherit',
          sparkline: {
            enabled: true
          }
        },
        colors: [accentColor],
        plotOptions: {
          radialBar: {
            startAngle: -110,
            endAngle: 110,
            hollow: {
              size: '68%'
            },
            track: {
              background: borderColor,
              strokeWidth: '100%'
            },
            dataLabels: {
              name: {
                show: true,
                fontSize: '12px',
                color: mutedColor,
                offsetY: 24
              },
              value: {
                fontSize: '32px',
                fontWeight: 700,
                color: headingColor,
                offsetY: -12
              }
            }
          }
        },
        fill: {
          type: 'gradient',
          gradient: {
            shade: 'light',
            type: 'horizontal',
            gradientToColors: [dangerColor],
            stops: [0, 100]
          }
        },
        stroke: {
          lineCap: 'round'
        },
        labels: ['of monthly goal']
      };
      const goalChart = new ApexCharts(document.querySelector('#goalChart'), goalOptions);
      goalChart.render();
      // Update charts on theme change
      document.addEventListener('themeChanged', function() {
        const s = getComputedStyle(document.documentElement);
        const newBorder = s.getPropertyValue('--border-color').trim();
        const newMuted = s.getPropertyValue('--muted-color').trim();
        const newHeading = s.getPropertyValue('--heading-color').trim();
        const newAccent = s.getPropertyValue('--accent-color').trim();
        const newDanger = s.getPropertyValue('--danger-color').trim();
        revenueChart.updateOptions({
          colors: [newAccent, newDanger],
          grid: {
            borderColor: newBorder
          },
          xaxis: {
            labels: {
              style: {
                colors: newMuted
              }
            }
          },
          yaxis: {
            labels: {
              style: {
                colors: newMuted
              }
            }
          }
        });
        goalChart.updateOptions({
          colors: [newAccent],
          plotOptions: {
            radialBar: {
              track: {
                background: newBorder
              },
              dataLabels: {
                name: {
                  color: newMuted
                },
                value: {
                  color: newHeading
                }
              }
            }
          },
          fill: {
            gradient: {
              gradientToColors: [newDanger]
            }
          }
        });
      });
    });
  </script>

  <script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"68c5ca450bae485a842ff76066d69420","spa":2}' crossorigin="anonymous"></script>
</body>

</html>