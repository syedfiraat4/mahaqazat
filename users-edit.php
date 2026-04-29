<?php
/**
 * Edit User Page
 */

require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Session.php';
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

Session::start();
Auth::requireAuth();
Auth::requireRole(['CEO', 'Dy CEO', 'Special Superintendent', 'System Administrator']);

$db = Database::getInstance();

$userId = intval($_GET['id'] ?? 0);
if (!$userId) {
    Session::flash('error', 'Invalid user ID.');
    redirect('/users/');
}

// Fetch user
$user = $db->fetch("
    SELECT u.*, p.name as post_name 
    FROM users u 
    JOIN posts p ON u.post_id = p.id 
    WHERE u.id = ?
", [$userId]);

if (!$user) {
    Session::flash('error', 'User not found.');
    redirect('/users/');
}

$errors = [];
$formData = $user;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    $action = $_POST['action'] ?? 'update';
    
    if ($action === 'update_status') {
        $newStatus = sanitize($_POST['status'] ?? '');
        if (in_array($newStatus, ['active', 'inactive', 'suspended'])) {
            $db->update('users', ['status' => $newStatus], 'id = :id', ['id' => $userId]);
            logActivity('update_user_status', 'users', $userId, "Changed status to: $newStatus");
            Session::flash('success', 'User status updated.');
            redirect('/users/edit.php?id=' . $userId);
        }
    } elseif ($action === 'reset_password') {
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (strlen($newPassword) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        } elseif ($newPassword !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        } else {
            $db->update('users', ['password' => Auth::hashPassword($newPassword)], 'id = :id', ['id' => $userId]);
            logActivity('reset_password', 'users', $userId, 'Password reset');
            Session::flash('success', 'Password reset successfully.');
            redirect('/users/edit.php?id=' . $userId);
        }
    } else {
        // Regular update
        $formData = [
            'name' => sanitize($_POST['name'] ?? ''),
            'mobile' => sanitize($_POST['mobile'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'post_id' => intval($_POST['post_id'] ?? 0),
            'office_type' => sanitize($_POST['office_type'] ?? 'head'),
            'office_id' => intval($_POST['office_id'] ?? 1),
            'department_id' => $_POST['department_id'] ? intval($_POST['department_id']) : null
        ];
        
        // Validation
        if (empty($formData['name'])) {
            $errors[] = 'Name is required.';
        }
        
        if (empty($formData['mobile'])) {
            $errors[] = 'Mobile number is required.';
        } elseif (!preg_match('/^[6-9]\d{9}$/', $formData['mobile'])) {
            $errors[] = 'Invalid mobile number format.';
        } else {
            // Check duplicate mobile (excluding current user)
            $existing = $db->fetch("SELECT id FROM users WHERE mobile = ? AND id != ?", [$formData['mobile'], $userId]);
            if ($existing) {
                $errors[] = 'Mobile number already registered.';
            }
        }
        
        // Get post info for validation
        $post = $db->fetch("SELECT name FROM posts WHERE id = ?", [$formData['post_id']]);
        $postName = $post['name'] ?? '';
        
        // Validate based on post
        if (in_array($postName, ['CEO', 'Dy CEO', 'Special Superintendent'])) {
            $formData['office_type'] = 'head';
            $formData['office_id'] = 1;
            $formData['department_id'] = null;
        } elseif ($postName === 'Superintendent') {
            $formData['office_type'] = 'head';
            $formData['office_id'] = 1;
            if (empty($formData['department_id'])) {
                $errors[] = 'Department is required for Superintendent.';
            }
        } elseif ($postName === 'District Waqf Officer') {
            $formData['office_type'] = 'district';
            $formData['department_id'] = null;
        } elseif ($postName === 'Clerk') {
            if ($formData['office_type'] === 'head') {
                $formData['office_id'] = 1;
                if (empty($formData['department_id'])) {
                    $errors[] = 'Department is required for Head Office Clerk.';
                }
            } else {
                $formData['department_id'] = null;
            }
        }
        
        // Update user if no errors
        if (empty($errors)) {
            try {
                $db->update('users', [
                    'name' => $formData['name'],
                    'mobile' => $formData['mobile'],
                    'email' => $formData['email'] ?: null,
                    'post_id' => $formData['post_id'],
                    'office_type' => $formData['office_type'],
                    'office_id' => $formData['office_id'],
                    'department_id' => $formData['department_id']
                ], 'id = :id', ['id' => $userId]);
                
                logActivity('update_user', 'users', $userId, "Updated user: {$formData['name']}");
                
                Session::flash('success', 'User updated successfully.');
                redirect('/users/');
                
            } catch (Exception $e) {
                $errors[] = 'An error occurred. Please try again.';
            }
        }
    }
}

// Get form options
$posts = getPosts();
$departments = getDepartments();
$districts = getDistricts();

$pageTitle = 'Edit User - ' . APP_NAME;
require_once __DIR__ . '/../../templates/header.php';
?>

<div class="container-fluid">
    <div class="page-header">
        <h1>Edit User</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/users/">Users</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
    
    <?= showFlashMessages() ?>
    
    <?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
            <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-person me-2"></i>User Details
                </div>
                <div class="card-body">
                    <form method="POST" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= sanitize($formData['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="mobile" name="mobile" 
                                       pattern="[6-9][0-9]{9}" maxlength="10"
                                       value="<?= sanitize($formData['mobile']) ?>" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= sanitize($formData['email'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="post_id" class="form-label">Post <span class="text-danger">*</span></label>
                                <select class="form-select" id="post_id" name="post_id" required>
                                    <option value="">Select Post</option>
                                    <?php foreach ($posts as $post): ?>
                                    <?php if ($post['name'] !== 'System Administrator'): ?>
                                    <option value="<?= $post['id'] ?>" <?= $formData['post_id'] == $post['id'] ? 'selected' : '' ?>>
                                        <?= sanitize($post['name']) ?>
                                    </option>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3" id="office_type_group" style="<?= $user['post_name'] === 'Clerk' ? '' : 'display: none;' ?>">
                            <div class="col-md-6">
                                <label for="office_type" class="form-label">Office Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="office_type" name="office_type">
                                    <option value="head" <?= $formData['office_type'] === 'head' ? 'selected' : '' ?>>Head Office</option>
                                    <option value="district" <?= $formData['office_type'] === 'district' ? 'selected' : '' ?>>District Office</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3" id="department_group" style="<?= in_array($user['post_name'], ['Superintendent']) || ($user['post_name'] === 'Clerk' && $user['office_type'] === 'head') ? '' : 'display: none;' ?>">
                            <div class="col-md-6">
                                <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">Select Department</option>
                                    <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>" <?= $formData['department_id'] == $dept['id'] ? 'selected' : '' ?>>
                                        <?= sanitize($dept['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3" id="district_group" style="<?= $user['post_name'] === 'District Waqf Officer' || ($user['post_name'] === 'Clerk' && $user['office_type'] === 'district') ? '' : 'display: none;' ?>">
                            <div class="col-md-6">
                                <label for="district_id" class="form-label">District <span class="text-danger">*</span></label>
                                <select class="form-select" id="district_id" name="district_id">
                                    <option value="">Select District</option>
                                    <?php foreach ($districts as $district): ?>
                                    <option value="<?= $district['id'] ?>" <?= $formData['office_id'] == $district['id'] ? 'selected' : '' ?>>
                                        <?= sanitize($district['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <input type="hidden" id="office_id" name="office_id" value="<?= $formData['office_id'] ?>">
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Update User
                            </button>
                            <a href="/users/" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Status Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-toggle-on me-2"></i>User Status
                </div>
                <div class="card-body">
                    <p>Current Status: <?= statusBadge($user['status']) ?></p>
                    <form method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update_status">
                        <div class="d-grid gap-2">
                            <?php if ($user['status'] !== 'active'): ?>
                            <button type="submit" name="status" value="active" class="btn btn-success btn-sm">
                                <i class="bi bi-check-circle me-1"></i>Activate
                            </button>
                            <?php endif; ?>
                            <?php if ($user['status'] !== 'inactive'): ?>
                            <button type="submit" name="status" value="inactive" class="btn btn-secondary btn-sm">
                                <i class="bi bi-pause-circle me-1"></i>Deactivate
                            </button>
                            <?php endif; ?>
                            <?php if ($user['status'] !== 'suspended'): ?>
                            <button type="submit" name="status" value="suspended" class="btn btn-danger btn-sm">
                                <i class="bi bi-x-circle me-1"></i>Suspend
                            </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Reset Password Card -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-key me-2"></i>Reset Password
                </div>
                <div class="card-body">
                    <form method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="reset_password">
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" 
                                   minlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-warning btn-sm w-100">
                            <i class="bi bi-arrow-repeat me-1"></i>Reset Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>
