<?php

require_once "includes/auth.php";
require_once "../includes/db.php";


$pageTitle = "Dashboard";

require_once "includes/header.php";
require_once "includes/sidebar.php";


$adminName = $_SESSION["admin_name"] ?? "abdessamad";

/* =========================================================
   1. Dynamic Year Selection (Starts at Current Year)
========================================================= */
$currentYear = (int) date("Y");

$yearsQuery = $pdo->query("SELECT DISTINCT YEAR(created_at) AS yr FROM bookings ORDER BY yr DESC");
$dbYears = $yearsQuery->fetchAll(PDO::FETCH_COLUMN);

if (empty($dbYears)) {
    $availableYears = [];
    for ($i = 0; $i <= 4; $i++) {
        $availableYears[] = $currentYear + $i;
    }
} else {
    $availableYears = array_map('intval', $dbYears);
    if (!in_array($currentYear, $availableYears, true)) {
        array_unshift($availableYears, $currentYear);
    }
}

$selectedYear = isset($_GET["year"]) && in_array((int)$_GET["year"], $availableYears, true)
    ? (int) $_GET["year"]
    : $currentYear;

/* =========================================================
   2. SQL Statistics Queries
========================================================= */
$totalRooms = (int) $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$availableRooms = (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'Available'")->fetchColumn();
$bookedRooms = (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'Booked'")->fetchColumn();
$blockedRooms = (int) $pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'Blocked'")->fetchColumn();

$totalUsers = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalAdmins = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$totalBookings = (int) $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();

// Revenue
$revenueThisMonth = (float) $pdo->query("
    SELECT IFNULL(SUM(DATEDIFF(b.check_out, b.check_in) * r.price), 0)
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE MONTH(b.created_at) = MONTH(CURRENT_DATE()) AND YEAR(b.created_at) = YEAR(CURRENT_DATE())
")->fetchColumn();

$revenueLastMonth = (float) $pdo->query("
    SELECT IFNULL(SUM(DATEDIFF(b.check_out, b.check_in) * r.price), 0)
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE MONTH(b.created_at) = MONTH(CURRENT_DATE() - INTERVAL 1 MONTH)
      AND YEAR(b.created_at) = YEAR(CURRENT_DATE() - INTERVAL 1 MONTH)
")->fetchColumn();

$revenueThisYearYTD = (float) $pdo->query("
    SELECT IFNULL(SUM(DATEDIFF(b.check_out, b.check_in) * r.price), 0)
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE YEAR(b.created_at) = YEAR(CURRENT_DATE())
")->fetchColumn();

$revenueLastYearYTD = (float) $pdo->query("
    SELECT IFNULL(SUM(DATEDIFF(b.check_out, b.check_in) * r.price), 0)
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE YEAR(b.created_at) = YEAR(CURRENT_DATE()) - 1
")->fetchColumn();

$totalRevenueAllTime = (float) $pdo->query("
    SELECT IFNULL(SUM(DATEDIFF(b.check_out, b.check_in) * r.price), 0)
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
")->fetchColumn();

$revenueThisWeek = (float) $pdo->query("
    SELECT IFNULL(SUM(DATEDIFF(b.check_out, b.check_in) * r.price), 0)
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE YEARWEEK(b.created_at, 1) = YEARWEEK(CURRENT_DATE(), 1)
")->fetchColumn();

$avgDailyRevenue = $revenueThisMonth > 0 ? ($revenueThisMonth / (int)date('t')) : 0.00;

/* =========================================================
   3. Chart Data
========================================================= */
$bookingData = array_fill(0, 12, 0);
$bookingStmt = $pdo->prepare("
    SELECT MONTH(created_at) AS month, COUNT(*) AS total
    FROM bookings
    WHERE YEAR(created_at) = ?
    GROUP BY MONTH(created_at)
");
$bookingStmt->execute([$selectedYear]);
while ($row = $bookingStmt->fetch(PDO::FETCH_ASSOC)) {
    $bookingData[$row["month"] - 1] = (int)$row["total"];
}

$revenueData = array_fill(0, 12, 0);
$revenueStmt = $pdo->prepare("
    SELECT MONTH(b.created_at) AS month, IFNULL(SUM(DATEDIFF(b.check_out, b.check_in) * r.price), 0) AS revenue
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE YEAR(b.created_at) = ?
    GROUP BY MONTH(b.created_at)
");
$revenueStmt->execute([$selectedYear]);
while ($row = $revenueStmt->fetch(PDO::FETCH_ASSOC)) {
    $revenueData[$row["month"] - 1] = (float)$row["revenue"];
}

$availPct = $totalRooms > 0 ? round(($availableRooms / $totalRooms) * 100) : 0;
$bookedPct = $totalRooms > 0 ? round(($bookedRooms / $totalRooms) * 100) : 0;
$blockedPct = $totalRooms > 0 ? round(($blockedRooms / $totalRooms) * 100) : 0;
?>

<div class="dashboard-wrapper p-4">
    
    <!-- Welcome Header -->
    <div class="welcome-section mb-4 bg-success-subtle p-4 rounded-3 shadow-sm">
        <h2 class="fw-bold mb-1">Hello, <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?> </h2>
        <p class="text-muted mb-0">Here is your dashboard overview.</p>
    </div>

    <!-- Top Stats Grid (8 Cards) -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-primary-subtle text-primary rounded-3 me-3">
                        <i class="fa-solid fa-dollar-sign fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total Revenue (This Month)</span>
                        <h4 class="fw-bold mb-0">$<?= number_format($revenueThisMonth, 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-success-subtle text-success rounded-3 me-3">
                        <i class="fa-solid fa-calendar-check fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total Bookings</span>
                        <h4 class="fw-bold mb-0"><?= $totalBookings ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-warning-subtle text-warning rounded-3 me-3">
                        <i class="fa-solid fa-users fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total Users</span>
                        <h4 class="fw-bold mb-0"><?= $totalUsers ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-info-subtle text-info rounded-3 me-3">
                        <i class="fa-solid fa-user-shield fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total Admins</span>
                        <h4 class="fw-bold mb-0"><?= $totalAdmins ?></h4>
                        <span class="text-muted small d-block">No change</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-primary-subtle text-primary rounded-3 me-3">
                        <i class="fa-solid fa-bed fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total Rooms</span>
                        <h4 class="fw-bold mb-0"><?= $totalRooms ?></h4>
                        <span class="text-muted small d-block">All Rooms</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-success-subtle text-success rounded-3 me-3">
                        <i class="fa-solid fa-door-open fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Available Rooms</span>
                        <h4 class="fw-bold mb-0"><?= $availableRooms ?></h4>
                        <span class="text-muted small d-block"><?= $availPct ?>% Available</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-danger-subtle text-danger rounded-3 me-3">
                        <i class="fa-solid fa-door-closed fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Booked Rooms</span>
                        <h4 class="fw-bold mb-0"><?= $bookedRooms ?></h4>
                        <span class="text-muted small d-block"><?= $bookedPct ?>% Booked</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="p-3 bg-secondary-subtle text-secondary rounded-3 me-3">
                        <i class="fa-solid fa-ban fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Blocked Rooms</span>
                        <h4 class="fw-bold mb-0"><?= $blockedRooms ?></h4>
                        <span class="text-muted small d-block"><?= $blockedPct ?>% Blocked</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row (Fixed Grid Heights & Padding) -->
    <div class="row g-4 mb-4 mt-5">
        <!-- Monthly Bookings -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-calendar me-2 text-primary"></i>Monthly Bookings</h6>
                    <select class="form-select form-select-sm   w-25   border-light-subtle shadow-none px-2 py-1" style="font-size: 0.85rem;" onchange="location.href='index.php?year='+this.value">
                        <?php foreach ($availableYears as $yr): ?>
                            <option value="<?= $yr ?>" <?= $yr === $selectedYear ? 'selected' : '' ?>><?= $yr ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="monthlyBookingsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Revenue by Month -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-chart-column me-2 text-primary"></i>Revenue by Month</h6>
                    <select class="form-select form-select-sm   w-25   border-light-subtle shadow-none px-2 py-1" style="font-size: 0.85rem;" onchange="location.href='index.php?year='+this.value">
                        <?php foreach ($availableYears as $yr): ?>
                            <option value="<?= $yr ?>" <?= $yr === $selectedYear ? 'selected' : '' ?>><?= $yr ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="revenueByMonthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Room Status -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Room Status</h6>
                </div>
                <div class="d-flex justify-content-center align-items-center" style="position: relative; height: 280px; width: 100%;">
                    <canvas id="roomStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Summaries Row -->
    <div class="row g-4 mb-4 mt-5">
        <!-- Revenue Summary -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <h6 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-wallet me-2"></i>Revenue Summary</h6>
                <div class="row g-2 text-center mb-3">
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <span class="text-muted d-block" style="font-size: 0.75rem;">This Month</span>
                            <strong class="d-block mt-1" style="font-size: 0.9rem;">$<?= number_format($revenueThisMonth, 2) ?></strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <span class="text-muted d-block" style="font-size: 0.75rem;">Last Month</span>
                            <strong class="d-block mt-1" style="font-size: 0.9rem;">$<?= number_format($revenueLastMonth, 2) ?></strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <span class="text-muted d-block" style="font-size: 0.75rem;">This Year (YTD)</span>
                            <strong class="d-block mt-1" style="font-size: 0.9rem;">$<?= number_format($revenueThisYearYTD, 2) ?></strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 bg-light rounded">
                            <span class="text-muted d-block" style="font-size: 0.75rem;">Last Year (YTD)</span>
                            <strong class="d-block mt-1" style="font-size: 0.9rem;">$<?= number_format($revenueLastYearYTD, 2) ?></strong>
                        </div>
                    </div>
                </div>
                <div class="p-2 bg-light border rounded d-flex justify-content-between align-items-center mt-auto">
                    <span class="text-muted small">Average Daily Revenue</span>
                    <strong class="fs-6">$<?= number_format($avgDailyRevenue, 2) ?></strong>
                </div>
            </div>
        </div>

        <!-- Revenue Summary (All Time) -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 p-3 h-100">
                <h6 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-chart-line me-2"></i>Revenue Summary (All Time)</h6>
                <div class="row text-center my-auto py-2">
                    <div class="col-4 border-end">
                        <span class="text-muted small d-block">Total Revenue (All Time)</span>
                        <h5 class="fw-bold mb-0 mt-1">$<?= number_format($totalRevenueAllTime, 2) ?></h5>
                    </div>
                    <div class="col-4 border-end">
                        <span class="text-muted small d-block">Total Bookings (All Time)</span>
                        <h5 class="fw-bold mb-0 mt-1"><?= number_format($totalBookings) ?></h5>
                    </div>
                    <div class="col-4">
                        <span class="text-muted small d-block">Revenue This Week</span>
                        <h5 class="fw-bold mb-0 mt-1">$<?= number_format($revenueThisWeek, 2) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

// 1. Line Chart
new Chart(document.getElementById('monthlyBookingsChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            data: <?= json_encode($bookingData) ?>,
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.08)',
            fill: true,
            tension: 0.3,
            pointRadius: 3,
            pointBackgroundColor: '#2563eb'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});

// 2. Bar Chart
new Chart(document.getElementById('revenueByMonthChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            data: <?= json_encode($revenueData) ?>,
            backgroundColor: '#2563eb',
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});

// 3. Donut Chart
new Chart(document.getElementById('roomStatusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Available', 'Booked', 'Blocked'],
        datasets: [{
            data: [<?= $availableRooms ?>, <?= $bookedRooms ?>, <?= $blockedRooms ?>],
            backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } }
            }
        },
        cutout: '70%'
    }
});
</script>

<?php require_once "includes/footer.php"; ?>