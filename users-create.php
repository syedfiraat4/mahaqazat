<?php
/**
 * Create User Page
 */

require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Session.php';
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/helpers.php';

Session::start();
Auth::requireAuth();
Auth::requireRole(['CEO', 'Dy CEO', 'Special Superintendent', 'System Administrator']);

$db = Database::getInstance();

$errors = [];
$formData = [
    'name' => '',
    'mobile' => '',
    'email' => '',
    'post_id' => '',
    'office_type' => 'head',
    'office_id' => '1',
    'department_id' => ''
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    
    // Collect form data
    $formData = [
        'name' => sanitize($_POST['name'] ?? ''),
        'mobile' => sanitize($_POST['mobile'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'post_id' => intval($_POST['post_id'] ?? 0),
        'office_type' => sanitize($_POST['office_type'] ?? 'head'),
        'office_id' => intval($_POST['office_id'] ?? 1),
        'department_id' => $_POST['department_id'] ? intval($_POST['department_id']) : null
    ];
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($formData['name'])) {
        $errors[] = 'Name is required.';
    }
    
    if (empty($formData['mobile'])) {
        $errors[] = 'Mobile number is required.';
    } elseif (!preg_match('/^[6-9]\d{9}$/', $formData['mobile'])) {
        $errors[] = 'Invalid mobile number format.';
    } else {
        // Check duplicate mobile
        $existing = $db->fetch("SELECT id FROM users WHERE mobile = ?", [$formData['mobile']]);
        if ($existing) {
            $errors[] = 'Mobile number already registered.';
        }
    }
    
    if ($formData['email'] && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }
    
    if (empty($formData['post_id'])) {
        $errors[] = 'Post is required.';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }
    
    // Get post info for validation
    $post = $db->fetch("SELECT name FROM posts WHERE id = ?", [$formData['post_id']]);
    $postName = $post['name'] ?? '';
    
    // Validate based on post
    if (in_array($postName, ['CEO', 'Dy CEO', 'Special Superintendent'])) {
        $formData['office_type'] = 'head';
        $formData['office_id'] = 1; // Head Office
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
        if (empty($formData['office_id']) || $formData['office_id'] == 1) {
            $errors[] = 'District is required for District Waqf Officer.';
        }
    } elseif ($postName === 'Clerk') {
        if ($formData['office_type'] === 'head') {
            $formData['office_id'] = 1;
            if (empty($formData['department_id'])) {
                $errors[] = 'Department is required for Head Office Clerk.';
            }
        } else {
            $formData['department_id'] = null;
            if (empty($formData['office_id']) || $formData['office_id'] == 1) {
                $errors[] = 'District is required for District Office Clerk.';
            }
        }
    }
    
    // Create user if no errors
    if (empty($errors)) {
        try {
            $userId = $db->insert('users', [
                'name' => $formData['name'],
                'mobile' => $formData['mobile'],
                'email' => $formData['email'] ?: null,
                'password' => Auth::hashPassword($password),
                'post_id' => $formData['post_id'],
                'office_type' => $formData['office_type'],
                'office_id' => $formData['office_id'],
                'department_id' => $formData['department_id'],
                'status' => 'active'
            ]);
            
            logActivity('create_user', 'users', $userId, "Created user: {$formData['name']}");
            
            Session::flash('success', 'User created successfully.');
            redirect('/users/');
            
        } catch (Exception $e) {
            $errors[] = 'An error occurred. Please try again.';
        }
    }
}

// Get form options
$posts = getPosts();
$departments = getDepartments();
$districts = getDistricts();

$pageTitle = 'Create User - ' . APP_NAME;
require_once __DIR__ . '/../../templates/header.php';
?>

<div class="container-fluid">
    <div class="page-header">
        <h1>Create User</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/users/">Users</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
    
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
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-person-plus me-2"></i>User Details
                </div>
                <div class="card-body">
                    <form method="POST" class="needs-validation" novalidate>
                        <?= csrfField() ?>
                        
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
                                <div class="form-text">10 digit mobile number</div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= sanitize($formData['email']) ?>">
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
                        
                        <!-- Office Type (for Clerk only) -->
                        <div class="row mb-3" id="office_type_group" style="display: none;">
                            <div class="col-md-6">
                                <label for="office_type" class="form-label">Office Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="office_type" name="office_type">
                                    <option value="head" <?= $formData['office_type'] === 'head' ? 'selected' : '' ?>>Head Office</option>
                                    <option value="district" <?= $formData['office_type'] === 'district' ? 'selected' : '' ?>>District Office</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Department (for Superintendent and Head Office Clerk) -->
                        <div class="row mb-3" id="department_group" style="display: none;">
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
                        
                        <!-- District (for DWO and District Clerk) -->
                        <div class="row mb-3" id="district_group" style="display: none;">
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
                        
                        <hr class="my-4">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       minlength="6" required>
                                <div class="form-text">Minimum 6 characters</div>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                       minlength="6" required>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Create User
                            </button>
                            <a href="/users/" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-info-circle me-2"></i>User Creation Rules
                </div>
                <div class="card-body">
                    <ul class="small mb-0">
                        <li class="mb-2"><strong>CEO / Dy CEO / Special Superintendent:</strong> Auto-assigned to Head Office, no department</li>
                        <li class="mb-2"><strong>Superintendent:</strong> Head Office with mandatory department selection</li>
                        <li class="mb-2"><strong>District Waqf Officer:</strong> Auto-assigned to District Office, must select district</li>
                        <li class="mb-2"><strong>Clerk:</strong> Must select office type, then department (if Head Office) or district (if District Office)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>
