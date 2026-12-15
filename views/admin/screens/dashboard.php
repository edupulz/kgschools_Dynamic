<?php

declare(strict_types=1);

use App\Core\Auth;

$canEnquiries = Auth::hasPermission('enquiries.view');
?>
<!-- Row 1: Primary Stat Cards (with monthly change pills) -->
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-card__top">
      <span class="stat-card__label">Total Enquiries</span>
      <i data-lucide="users" class="stat-card__icon stat-card__icon--1"></i>
    </div>
    <div class="stat-card__value"><?= number_format($totalEnquiries) ?></div>
    <span class="stat-pill"><?= e($totalEnquiriesDelta) ?></span>
  </div>

  <div class="stat-card">
    <div class="stat-card__top">
      <span class="stat-card__label">New Enquiries This Month</span>
      <i data-lucide="trending-up" class="stat-card__icon stat-card__icon--2"></i>
    </div>
    <div class="stat-card__value"><?= number_format($newEnquiriesThisMonth) ?></div>
    <span class="stat-pill"><?= e($newEnquiriesDelta) ?></span>
  </div>

  <div class="stat-card">
    <div class="stat-card__top">
      <span class="stat-card__label">Job Applications</span>
      <i data-lucide="briefcase" class="stat-card__icon stat-card__icon--3"></i>
    </div>
    <div class="stat-card__value"><?= number_format($totalApplications) ?></div>
    <span class="stat-pill"><?= e($applicationsDelta) ?></span>
  </div>

  <div class="stat-card">
    <div class="stat-card__top">
      <span class="stat-card__label">Conversion Rate</span>
      <i data-lucide="target" class="stat-card__icon stat-card__icon--4"></i>
    </div>
    <div class="stat-card__value"><?= number_format($conversionRate, 1) ?>%</div>
    <span class="stat-pill"><?= e($conversionDelta) ?></span>
  </div>
</div>

<!-- Row 2: Secondary Stat Cards -->
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-card__top">
      <span class="stat-card__label">Announcements</span>
      <i data-lucide="megaphone" class="stat-card__icon stat-card__icon--5"></i>
    </div>
    <div class="stat-card__value"><?= number_format($announcementCount) ?></div>
  </div>

  <div class="stat-card">
    <div class="stat-card__top">
      <span class="stat-card__label">Pages</span>
      <i data-lucide="file-text" class="stat-card__icon stat-card__icon--6"></i>
    </div>
    <div class="stat-card__value"><?= number_format($pageCount) ?></div>
  </div>

  <div class="stat-card">
    <div class="stat-card__top">
      <span class="stat-card__label">Gallery Photos</span>
      <i data-lucide="image" class="stat-card__icon stat-card__icon--7"></i>
    </div>
    <div class="stat-card__value"><?= number_format($galleryPhotoCount) ?></div>
  </div>

  <div class="stat-card">
    <div class="stat-card__top">
      <span class="stat-card__label">Admitted</span>
      <i data-lucide="award" class="stat-card__icon stat-card__icon--8"></i>
    </div>
    <div class="stat-card__value"><?= number_format($admittedTotal) ?></div>
  </div>
</div>

<!-- Row 3: Charts -->
<div class="admin-grid-charts">
  <div class="admin-card">
    <h2 class="admin-card__title">Enquiry Trend</h2>
<?php if (!$hasTrendData) : ?>
    <div class="empty-state">
      <i data-lucide="trending-up" width="22" height="22"></i>
      <div class="empty-state__title">No trend data yet</div>
      <div>Enquiries and job applications from the last 6 months will appear here.</div>
    </div>
<?php else : ?>
    <div class="chart-box">
      <canvas id="enquiryTrendChart"></canvas>
    </div>
<?php endif; ?>
  </div>

  <div class="admin-card">
    <h2 class="admin-card__title">Enquiries by Grade</h2>
<?php if (!$hasGradeData) : ?>
    <div class="empty-state">
      <i data-lucide="pie-chart" width="22" height="22"></i>
      <div class="empty-state__title">No grade breakdown yet</div>
      <div>Submit an admission enquiry to see grade-level distribution.</div>
    </div>
<?php else : ?>
    <div class="chart-box">
      <canvas id="enquiriesGradeChart"></canvas>
    </div>
<?php endif; ?>
  </div>
</div>

<!-- Row 4: Panels -->
<div class="admin-grid-2">
  <div class="admin-card">
    <div class="panel-header">
      <h2 class="panel-header__title">Grade-wise Admissions</h2>
<?php if ($canEnquiries) : ?>
      <a href="<?= base_url('admin/enquiries') ?>" class="panel-header__link">View All</a>
<?php endif; ?>
    </div>

<?php if (!$hasAdmittedData) : ?>
    <div class="empty-state">
      <i data-lucide="award" width="22" height="22"></i>
      <div class="empty-state__title">No admissions recorded yet</div>
      <div>Enrolled students against wing seat capacity will appear here.</div>
    </div>
<?php else : ?>
    <div class="progress-list">
<?php foreach ($gradeAdmissions as $row) : ?>
      <div>
        <div class="progress-row__top">
          <div>
            <div class="progress-row__title"><?= e($row['wing']) ?></div>
            <div class="progress-row__sub"><?= (int) $row['total_enquiries'] ?> enquiries</div>
          </div>
        </div>
        <div class="progress-row__bar-wrap">
          <div class="progress-track">
            <div class="progress-fill" style="width: <?= (int) $row['pct'] ?>%;"></div>
          </div>
          <div class="progress-row__meta">
            <span class="progress-row__pct"><?= (int) $row['pct'] ?>%</span>
            <span class="progress-row__sub"><?= (int) $row['enrolled'] ?>/<?= (int) $row['seats'] ?></span>
          </div>
        </div>
      </div>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>

  <div class="admin-card">
    <div class="panel-header">
      <h2 class="panel-header__title">Recent Enquiries</h2>
<?php if ($canEnquiries) : ?>
      <a href="<?= base_url('admin/enquiries') ?>" class="panel-header__link">View All</a>
<?php endif; ?>
    </div>

<?php if (empty($recentEnquiries)) : ?>
    <div class="empty-state">
      <i data-lucide="inbox" width="22" height="22"></i>
      <div class="empty-state__title">No admission enquiries yet</div>
      <div>New student enquiries submitted on the website will appear here.</div>
    </div>
<?php else : ?>
    <div class="enquiry-list">
<?php foreach ($recentEnquiries as $enq) : ?>
<?php
$status = (string) ($enq['status'] ?? 'new');
$badgeClass = $status === 'new' ? 'badge-pill badge-pill--dark' : 'badge-pill';
?>
      <div class="enquiry-row">
        <div>
          <div class="enquiry-row__top">
            <span class="enquiry-row__code">ENQ-<?= str_pad((string) $enq['id'], 4, '0', STR_PAD_LEFT) ?></span>
            <span class="<?= $badgeClass ?>"><?= e(ucfirst($status)) ?></span>
<?php if ((int) ($enq['is_demo'] ?? 0) === 1) : ?>
            <span class="badge-pill badge-pill--muted">Demo</span>
<?php endif; ?>
          </div>
          <div class="enquiry-row__name"><?= e($enq['student_name']) ?></div>
          <div class="enquiry-row__sub">Parent: <?= e($enq['father_name']) ?></div>
        </div>
        <div class="enquiry-row__right">
          <div class="enquiry-row__grade">Grade <?= e($enq['grade']) ?></div>
          <div class="enquiry-row__date"><?= e(date('d M Y', strtotime((string) $enq['created_at']))) ?></div>
        </div>
      </div>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</div>

<?php if ($hasTrendData || $hasGradeData) : ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!window.Chart) return;

<?php if ($hasTrendData) : ?>
  var trendCtx = document.getElementById('enquiryTrendChart');
  if (trendCtx) {
    new Chart(trendCtx, {
      type: 'line',
      data: {
        labels: <?= json_encode($trendLabels) ?>,
        datasets: [
          {
            label: 'Enquiries',
            data: <?= json_encode($trendEnquiries) ?>,
            borderColor: '#155DFC',
            backgroundColor: '#FFFFFF',
            pointBackgroundColor: '#FFFFFF',
            pointBorderColor: '#155DFC',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 5,
            tension: 0.25,
            showLine: true
          },
          {
            label: 'Applications',
            data: <?= json_encode($trendApplications) ?>,
            borderColor: '#009966',
            backgroundColor: '#FFFFFF',
            pointBackgroundColor: '#FFFFFF',
            pointBorderColor: '#009966',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 5,
            tension: 0.25,
            showLine: true
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              usePointStyle: true,
              pointStyle: 'circle',
              boxWidth: 6,
              boxHeight: 6,
              padding: 16,
              color: '#030213',
              font: { family: '"Segoe UI", system-ui, sans-serif', size: 12 }
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#717182', font: { size: 12 } }
          },
          y: {
            beginAtZero: true,
            ticks: { precision: 0, color: '#717182', font: { size: 12 } },
            grid: { color: '#F3F3F5' }
          }
        }
      }
    });
  }
<?php endif; ?>

<?php if ($hasGradeData) : ?>
  var gradeCtx = document.getElementById('enquiriesGradeChart');
  if (gradeCtx) {
    new Chart(gradeCtx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode(array_keys($gradeGroups)) ?>,
        datasets: [{
          data: <?= json_encode(array_map(static fn (array $g): int => (int) $g['total'], array_values($gradeGroups))) ?>,
          backgroundColor: ['#155DFC', '#00A63E', '#9810FA', '#F54900'],
          borderColor: '#FFFFFF',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '64%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              usePointStyle: true,
              pointStyle: 'circle',
              boxWidth: 6,
              boxHeight: 6,
              padding: 16,
              color: '#030213',
              font: { family: '"Segoe UI", system-ui, sans-serif', size: 12 }
            }
          }
        }
      }
    });
  }
<?php endif; ?>
});
</script>
<?php endif; ?>
