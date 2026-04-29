<?php
/**
 * Dashboard Page
 */

require_once 'includes/Database.php';
require_once 'includes/Session.php';
require_once 'includes/Auth.php';
require_once 'includes/helpers.php';

Session::start();
Auth::requireAuth();

$db = Database::getInstance();
$user = Session::getUser();

// Get statistics based on user role
$stats = [];

// Common stats for all users
$stats['pending_approvals'] = 0;

// Role-specific stats
if (Auth::hasRole(['CEO', 'Dy CEO', 'Special Superintendent', 'System Administrator'])) {
    // Executive level - full overview
    $stats['total_kazis'] = $db->fetch("SELECT COUNT(*) as count FROM kazis")['count'];
    $stats['active_kazis'] = $db->fetch("SELECT COUNT(*) as count FROM kazis WHERE status = 'active'")['count'];
    $stats['pending_kazis'] = $db->fetch("SELECT COUNT(*) as count FROM kazis WHERE status = 'pending'")['count'];
    $stats['total_marriages'] = $db->fetch("SELECT COUNT(*) as count FROM marriages WHERE is_legacy = 0")['count'];
    $stats['total_certificates'] = $db->fetch("SELECT COUNT(*) as count FROM certificates WHERE status = 'approved'")['count'];
    $stats['total_booklets'] = $db->fetch("SELECT COUNT(*) as count FROM booklets")['count'];
    $stats['booklets_in_use'] = $db->fetch("SELECT COUNT(*) as count FROM booklets WHERE status IN ('issued', 'in_use')")['count'];
    
    // Revenue
    $revenue = $db->fetch("SELECT COALESCE(SUM(total_amount), 0) as total FROM kazi_booklet_sales");
    $stats['total_revenue'] = $revenue['total'];
    
    // District-wise stats
    $districtStats = $db->fetchAll("
        SELECT o.name as district, 
               COUNT(DISTINCT k.id) as kazis,
               COUNT(DISTINCT m.id) as marriages
        FROM offices o
        LEFT JOIN kazis k ON o.id = k.district_id AND k.status = 'active'
        LEFT JOIN marriages m ON o.id = m.district_id AND m.status = 'approved'
        WHERE o.type = 'district'
        GROUP BY o.id, o.name
        ORDER BY marriages DESC
        LIMIT 10
    ");
    
    // Pending approvals count
    $pendingKazi = $db->fetch("SELECT COUNT(*) as count FROM kazis WHERE status = 'pending'")['count'];
    $pendingMarriage = $db->fetch("SELECT COUNT(*) as count FROM marriages WHERE status = 'pending'")['count'];
    $pendingCert = $db->fetch("SELECT COUNT(*) as count FROM certificates WHERE status = 'pending'")['count'];
    $stats['pending_approvals'] = $pendingKazi + $pendingMarriage + $pendingCert;
    
} elseif (Auth::hasDepartment(['Qazat'])) {
    // Qazat Department
    $stats['total_kazis'] = $db->fetch("SELECT COUNT(*) as count FROM kazis")['count'];
    $stats['pending_kazis'] = $db->fetch("SELECT COUNT(*) as count FROM kazis WHERE status = 'pending'")['count'];
    $stats['total_marriages'] = $db->fetch("SELECT COUNT(*) as count FROM marriages")['count'];
    $stats['pending_marriages'] = $db->fetch("SELECT COUNT(*) as count FROM marriages WHERE status = 'pending'")['count'];
    $stats['total_certificates'] = $db->fetch("SELECT COUNT(*) as count FROM certificates")['count'];
    $stats['pending_certificates'] = $db->fetch("SELECT COUNT(*) as count FROM certificates WHERE status = 'pending'")['count'];
    $stats['pending_approvals'] = $stats['pending_kazis'] + $stats['pending_marriages'] + $stats['pending_certificates'];
    
} elseif (Auth::hasDepartment(['Store'])) {
    // Store Department
    $stats['total_batches'] = $db->fetch("SELECT COUNT(*) as count FROM batches")['count'];
    $stats['batches_in_store'] = $db->fetch("SELECT COUNT(*) as count FROM batches WHERE status = 'in_store'")['count'];
    $stats['batches_dispatched'] = $db->fetch("SELECT COUNT(*) as count FROM batches WHERE status = 'dispatched'")['count'];
    $stats['pending_requests'] = $db->fetch("SELECT COUNT(*) as count FROM booklet_requests WHERE status IN ('submitted', 'accounts_approved')")['count'];
    $stats['pending_approvals'] = $stats['pending_requests'];
    
} elseif (Auth::hasDepartment(['Accounts'])) {
    // Accounts Department
    $stats['pending_receipts'] = $db->fetch("SELECT COUNT(*) as count FROM sale_receipts WHERE verification_status = 'pending'")['count'];
    $stats['verified_receipts'] = $db->fetch("SELECT COUNT(*) as count FROM sale_receipts WHERE verification_status = 'verified'")['count'];
    $stats['pending_requests'] = $db->fetch("SELECT COUNT(*) as count FROM booklet_requests WHERE status = 'accounts_pending'")['count'];
    $revenue = $db->fetch("SELECT COALESCE(SUM(total_amount), 0) as total FROM sale_receipts WHERE verification_status = 'verified'");
    $stats['verified_revenue'] = $revenue['total'];
    $stats['pending_approvals'] = $stats['pending_receipts'] + $stats['pending_requests'];
    
} elseif (Auth::isDistrictOffice()) {
    // District Office
    $districtId = Session::getOfficeId();
    $stats['district_kazis'] = $db->fetch("SELECT COUNT(*) as count FROM kazis WHERE district_id = ? AND status = 'active'", [$districtId])['count'];
    $stats['district_batches'] = $db->fetch("SELECT COUNT(*) as count FROM batches WHERE current_holder_type = 'district' AND current_holder_id = ?", [$districtId])['count'];
    $stats['district_marriages'] = $db->fetch("SELECT COUNT(*) as count FROM marriages WHERE district_id = ?", [$districtId])['count'];
    $stats['pending_submissions'] = $db->fetch("SELECT COUNT(*) as count FROM batches WHERE status = 'issued_to_kazi' AND current_holder_id IN (SELECT id FROM kazis WHERE district_id = ?)", [$districtId])['count'];
}

// Recent activities
$recentActivities = $db->fetchAll("
    SELECT ul.*, u.name as user_name
    FROM user_logs ul
    JOIN users u ON ul.user_id = u.id
    ORDER BY ul.created_at DESC
    LIMIT 10
");

$pageTitle = 'Dashboard - ' . APP_NAME;
require_once 'templates/header.php';
?>

<div class="container-fluid">
    <div class="page-header">
        <h1>Dashboard</h1>
        <p class="text-muted">Welcome back, <?= sanitize($user['name']) ?></p>
    </div>
    
    <?= showFlashMessages() ?>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <?php if (Auth::hasRole(['CEO', 'Dy CEO', 'Special Superintendent', 'System Administrator'])): ?>
        <!-- Executive Dashboard -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-person-badge stat-icon text-primary"></i>
                    <div class="stat-value text-primary"><?= number_format($stats['active_kazis'] ?? 0) ?></div>
                    <div class="stat-label">Active Kazis</div>
                    <?php if (($stats['pending_kazis'] ?? 0) > 0): ?>
                    <small class="text-warning"><?= $stats['pending_kazis'] ?> pending approval</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-heart stat-icon text-danger"></i>
                    <div class="stat-value text-danger"><?= number_format($stats['total_marriages'] ?? 0) ?></div>
                    <div class="stat-label">Marriage Records</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-file-earmark-text stat-icon text-success"></i>
                    <div class="stat-value text-success"><?= number_format($stats['total_certificates'] ?? 0) ?></div>
                    <div class="stat-label">Certificates Issued</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-currency-rupee stat-icon text-info"></i>
                    <div class="stat-value text-info"><?= formatCurrency($stats['total_revenue'] ?? 0) ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
            </div>
        </div>
        
        <?php elseif (Auth::hasDepartment(['Qazat'])): ?>
        <!-- Qazat Department Dashboard -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-person-badge stat-icon text-primary"></i>
                    <div class="stat-value text-primary"><?= number_format($stats['total_kazis'] ?? 0) ?></div>
                    <div class="stat-label">Total Kazis</div>
                    <?php if (($stats['pending_kazis'] ?? 0) > 0): ?>
                    <a href="kazis/?status=pending" class="text-warning small"><?= $stats['pending_kazis'] ?> pending</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-heart stat-icon text-danger"></i>
                    <div class="stat-value text-danger"><?= number_format($stats['total_marriages'] ?? 0) ?></div>
                    <div class="stat-label">Marriage Records</div>
                    <?php if (($stats['pending_marriages'] ?? 0) > 0): ?>
                    <a href="marriages/?status=pending" class="text-warning small"><?= $stats['pending_marriages'] ?> pending</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-file-earmark-text stat-icon text-success"></i>
                    <div class="stat-value text-success"><?= number_format($stats['total_certificates'] ?? 0) ?></div>
                    <div class="stat-label">Certificates</div>
                    <?php if (($stats['pending_certificates'] ?? 0) > 0): ?>
                    <a href="certificates/?status=pending" class="text-warning small"><?= $stats['pending_certificates'] ?> pending</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-hourglass-split stat-icon text-warning"></i>
                    <div class="stat-value text-warning"><?= number_format($stats['pending_approvals'] ?? 0) ?></div>
                    <div class="stat-label">Pending Approvals</div>
                </div>
            </div>
        </div>
        
        <?php elseif (Auth::hasDepartment(['Store'])): ?>
        <!-- Store Department Dashboard -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-journal-bookmark stat-icon text-primary"></i>
                    <div class="stat-value text-primary"><?= number_format($stats['total_batches'] ?? 0) ?></div>
                    <div class="stat-label">Total Batches</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-box-seam stat-icon text-success"></i>
                    <div class="stat-value text-success"><?= number_format($stats['batches_in_store'] ?? 0) ?></div>
                    <div class="stat-label">In Store</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-truck stat-icon text-info"></i>
                    <div class="stat-value text-info"><?= number_format($stats['batches_dispatched'] ?? 0) ?></div>
                    <div class="stat-label">Dispatched</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-hourglass-split stat-icon text-warning"></i>
                    <div class="stat-value text-warning"><?= number_format($stats['pending_requests'] ?? 0) ?></div>
                    <div class="stat-label">Pending Requests</div>
                </div>
            </div>
        </div>
        
        <?php elseif (Auth::hasDepartment(['Accounts'])): ?>
        <!-- Accounts Department Dashboard -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-receipt stat-icon text-warning"></i>
                    <div class="stat-value text-warning"><?= number_format($stats['pending_receipts'] ?? 0) ?></div>
                    <div class="stat-label">Pending Receipts</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-check-circle stat-icon text-success"></i>
                    <div class="stat-value text-success"><?= number_format($stats['verified_receipts'] ?? 0) ?></div>
                    <div class="stat-label">Verified Receipts</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-file-earmark-check stat-icon text-info"></i>
                    <div class="stat-value text-info"><?= number_format($stats['pending_requests'] ?? 0) ?></div>
                    <div class="stat-label">Pending Requests</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-currency-rupee stat-icon text-primary"></i>
                    <div class="stat-value text-primary"><?= formatCurrency($stats['verified_revenue'] ?? 0) ?></div>
                    <div class="stat-label">Verified Revenue</div>
                </div>
            </div>
        </div>
        
        <?php elseif (Auth::isDistrictOffice()): ?>
        <!-- District Office Dashboard -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-person-badge stat-icon text-primary"></i>
                    <div class="stat-value text-primary"><?= number_format($stats['district_kazis'] ?? 0) ?></div>
                    <div class="stat-label">Active Kazis</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-journal-bookmark stat-icon text-success"></i>
                    <div class="stat-value text-success"><?= number_format($stats['district_batches'] ?? 0) ?></div>
                    <div class="stat-label">Batches in Stock</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-heart stat-icon text-danger"></i>
                    <div class="stat-value text-danger"><?= number_format($stats['district_marriages'] ?? 0) ?></div>
                    <div class="stat-label">Marriage Records</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <i class="bi bi-hourglass-split stat-icon text-warning"></i>
                    <div class="stat-value text-warning"><?= number_format($stats['pending_submissions'] ?? 0) ?></div>
                    <div class="stat-label">Pending Submissions</div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="row g-4">
        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-lightning me-2"></i>Quick Actions
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if (Auth::hasDepartment(['Qazat']) || Auth::hasRole(['System Administrator'])): ?>
                        <a href="kazis/create.php" class="btn btn-outline-primary">
                            <i class="bi bi-person-plus me-2"></i>Add New Kazi
                        </a>
                        <a href="marriages/create.php" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-2"></i>New Marriage Entry
                        </a>
                        <a href="certificates/create.php" class="btn btn-outline-primary">
                            <i class="bi bi-file-earmark-plus me-2"></i>New Certificate Request
                        </a>
                        <?php endif; ?>
                        
                        <?php if (Auth::hasDepartment(['Store'])): ?>
                        <a href="booklets/print-batches.php?action=create" class="btn btn-outline-primary">
                            <i class="bi bi-printer me-2"></i>Create Print Batch
                        </a>
                        <a href="booklets/requests.php" class="btn btn-outline-primary">
                            <i class="bi bi-list-check me-2"></i>View Requests
                        </a>
                        <?php endif; ?>
                        
                        <?php if (Auth::hasDepartment(['Accounts'])): ?>
                        <a href="accounts/receipts.php" class="btn btn-outline-primary">
                            <i class="bi bi-receipt me-2"></i>Verify Receipts
                        </a>
                        <?php endif; ?>
                        
                        <?php if (Auth::isDistrictOffice()): ?>
                        <a href="booklets/requests.php?action=create" class="btn btn-outline-primary">
                            <i class="bi bi-cart-plus me-2"></i>Request Booklets
                        </a>
                        <a href="booklets/sales.php" class="btn btn-outline-primary">
                            <i class="bi bi-cash me-2"></i>Sell to Kazi
                        </a>
                        <?php endif; ?>
                        
                        <?php if (Auth::hasRole(['CEO', 'Dy CEO', 'Special Superintendent', 'System Administrator'])): ?>
                        <a href="users/create.php" class="btn btn-outline-primary">
                            <i class="bi bi-person-plus me-2"></i>Add New User
                        </a>
                        <a href="reports/" class="btn btn-outline-primary">
                            <i class="bi bi-graph-up me-2"></i>View Reports
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Recent Activity</span>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($recentActivities)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-2">No recent activity</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Module</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentActivities as $activity): ?>
                                <tr>
                                    <td><?= sanitize($activity['user_name']) ?></td>
                                    <td><?= sanitize($activity['action']) ?></td>
                                    <td><?= sanitize($activity['module'] ?? '-') ?></td>
                                    <td><?= formatDateTime($activity['created_at']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
