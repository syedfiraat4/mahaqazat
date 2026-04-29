<?php
/**
 * Users List Page
 */

require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Session.php';
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

Session::start();
Auth::requireAuth();
Auth::requireRole(['CEO', 'Dy CEO', 'Special Superintendent', 'System Administrator']);

$db = Database::getInstance();

// Filters
$search = sanitize($_GET['search'] ?? '');
$statusFilter = sanitize($_GET['status'] ?? '');
$postFilter = sanitize($_GET['post'] ?? '');
$officeFilter = sanitize($_GET['office'] ?? '');

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Build query
$where = [];
$params = [];

if ($search) {
    $where[] = "(u.name LIKE ? OR u.mobile LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($statusFilter) {
    $where[] = "u.status = ?";
    $params[] = $statusFilter;
}

if ($postFilter) {
    $where[] = "u.post_id = ?";
    $params[] = $postFilter;
}

if ($officeFilter) {
    $where[] = "u.office_id = ?";
    $params[] = $officeFilter;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total
$countQuery = "SELECT COUNT(*) as total FROM users u $whereClause";
$total = $db->fetch($countQuery, $params)['total'];
$totalPages = ceil($total / $perPage);

// Fetch users
$query = "
    SELECT u.*, p.name as post_name, o.name as office_name, d.name as department_name
    FROM users u
    JOIN posts p ON u.post_id = p.id
    JOIN offices o ON u.office_id = o.id
    LEFT JOIN departments d ON u.department_id = d.id
    $whereClause
    ORDER BY u.created_at DESC
    LIMIT $perPage OFFSET $offset
";
$users = $db->fetchAll($query, $params);

// Get filter options
$posts = getPosts();
$offices = $db->fetchAll("SELECT id, name, type FROM offices ORDER BY type, name");

$pageTitle = 'User Management - ' . APP_NAME;
require_once __DIR__ . '/../../templates/header.php';
?>

<div class="container-fluid">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1>User Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </nav>
        </div>
        <a href="/users/create.php" class="btn btn-primary">
            <i class="bi bi-person-plus me-2"></i>Add User
        </a>
    </div>
    
    <?= showFlashMessages() ?>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form id="filter-form" method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" class="form-control" name="search" 
                           placeholder="Search by name or mobile..." value="<?= $search ?>">
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="status">
                        <option value="">All Status</option>
                        <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        <option value="suspended" <?= $statusFilter === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        <option value="transferred" <?= $statusFilter === 'transferred' ? 'selected' : '' ?>>Transferred</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="post">
                        <option value="">All Posts</option>
                        <?php foreach ($posts as $post): ?>
                        <option value="<?= $post['id'] ?>" <?= $postFilter == $post['id'] ? 'selected' : '' ?>>
                            <?= sanitize($post['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="office">
                        <option value="">All Offices</option>
                        <optgroup label="Head Office">
                            <?php foreach ($offices as $office): ?>
                            <?php if ($office['type'] === 'head'): ?>
                            <option value="<?= $office['id'] ?>" <?= $officeFilter == $office['id'] ? 'selected' : '' ?>>
                                <?= sanitize($office['name']) ?>
                            </option>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="District Offices">
                            <?php foreach ($offices as $office): ?>
                            <?php if ($office['type'] === 'district'): ?>
                            <option value="<?= $office['id'] ?>" <?= $officeFilter == $office['id'] ? 'selected' : '' ?>>
                                <?= sanitize($office['name']) ?>
                            </option>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary me-2">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="/users/" id="clear-filters" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Post</th>
                            <th>Office</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th width="100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1"></i>
                                <p class="mt-2 mb-0">No users found</p>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-medium"><?= sanitize($user['name']) ?></div>
                                        <small class="text-muted"><?= sanitize($user['email'] ?? '') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= sanitize($user['mobile']) ?></td>
                            <td><?= sanitize($user['post_name']) ?></td>
                            <td><?= sanitize($user['office_name']) ?></td>
                            <td><?= sanitize($user['department_name'] ?? '-') ?></td>
                            <td><?= statusBadge($user['status']) ?></td>
                            <td><?= $user['last_login_at'] ? formatDateTime($user['last_login_at']) : '-' ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="/users/view.php?id=<?= $user['id'] ?>" class="btn btn-outline-primary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="/users/edit.php?id=<?= $user['id'] ?>" class="btn btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if ($totalPages > 1): ?>
        <div class="card-footer">
            <?= pagination($page, $totalPages, '/users/') ?>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="text-muted small mt-2">
        Showing <?= count($users) ?> of <?= $total ?> users
    </div>
</div>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>
