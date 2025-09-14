<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../includes/modern_dashboard_layout.php';

$success_message = '';
$error_message = '';

// Handle logo upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_logo'])) {
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/';
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        $file_type = $_FILES['logo']['type'];
        $file_size = $_FILES['logo']['size'];
        $file_tmp = $_FILES['logo']['tmp_name'];
        $file_name = $_FILES['logo']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Validate file type
        if (!in_array($file_type, $allowed_types)) {
            $error_message = "Invalid file type. Please upload a JPEG, PNG, GIF, or WebP image.";
        }
        // Validate file size
        elseif ($file_size > $max_size) {
            $error_message = "File too large. Please upload an image smaller than 2MB.";
        }
        // Validate file extension
        elseif (!in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $error_message = "Invalid file extension. Please upload a JPEG, PNG, GIF, or WebP image.";
        }
        else {
            // Create upload directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Generate unique filename
            $new_filename = 'logo_' . time() . '.' . $file_ext;
            $upload_path = $upload_dir . $new_filename;
            
            // Move uploaded file
            if (move_uploaded_file($file_tmp, $upload_path)) {
                // Update the logo reference in the database or config
                // For now, we'll rename the new file to logo.png to replace the existing one
                $final_path = $upload_dir . basename(APP_LOGO_PATH);
                
                // Backup old logo if it exists
                if (file_exists($final_path)) {
                    $backup_path = $upload_dir . 'logo_backup_' . time() . '.png';
                    copy($final_path, $backup_path);
                }
                
                // Rename new file to logo.png
                if (rename($upload_path, $final_path)) {
                    // Update the logo in the content management system
                    try {
                        $updateStmt = $pdo->prepare("UPDATE landing_content SET content_value = ? WHERE content_key = 'site_logo'");
                        $updateStmt->execute([APP_LOGO_PATH]);
                        
                        // If no row was updated, insert a new one
                        if ($updateStmt->rowCount() == 0) {
                            $insertStmt = $pdo->prepare("INSERT INTO landing_content (content_key, content_value, content_type, section) VALUES ('site_logo', ?, 'image', 'navigation')");
                            $insertStmt->execute([APP_LOGO_PATH]);
                        }
                    } catch (Exception $e) {
                        // Log error but don't fail the upload
                        error_log("Error updating logo in content management: " . $e->getMessage());
                    }
                    
                    $success_message = "Logo uploaded successfully!";
                } else {
                    $error_message = "Error saving logo file.";
                }
            } else {
                $error_message = "Error uploading file.";
            }
        }
    } else {
        $error_message = "No file selected or upload error occurred.";
    }
}

// Get current logo info with improved path resolution
$logo_path = '../' . APP_LOGO_PATH;
$logo_exists = file_exists($logo_path);
$logo_size = $logo_exists ? filesize($logo_path) : 0;
$logo_modified = $logo_exists ? date('Y-m-d H:i:s', filemtime($logo_path)) : '';

// Use the centralized logo URL function

// Only render header if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardHeader('System Settings', 'Manage system configuration and settings', 'settings', 'admin');
}
?>

<style>
    .settings-section {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    
    .settings-header {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 1.5rem;
        border-bottom: 1px solid #dee2e6;
    }
    
    .settings-body {
        padding: 2rem;
    }
    
    .logo-preview {
        max-width: 200px;
        max-height: 100px;
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        margin-bottom: 1rem;
    }
    
    .logo-preview img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    
    .logo-info {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    
    .upload-area {
        border: 2px dashed #007bff;
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
        background: #f8f9ff;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .upload-area:hover {
        border-color: #0056b3;
        background: #e6f3ff;
    }
    
    .upload-area.dragover {
        border-color: #28a745;
        background: #e8f5e8;
    }
    
    .file-input {
        display: none;
    }
    
    .upload-icon {
        font-size: 3rem;
        color: #007bff;
        margin-bottom: 1rem;
    }
    
    .upload-text {
        color: #6c757d;
        margin-bottom: 0.5rem;
    }
    
    .upload-hint {
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .btn-upload {
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-upload:hover {
        background: linear-gradient(135deg, #0056b3, #004085);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,123,255,0.3);
    }
    
    .settings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }
    
    .setting-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        padding: 1.5rem;
        border: 1px solid #e9ecef;
    }
    
    .setting-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .setting-icon {
        color: #007bff;
        font-size: 1.2rem;
    }
</style>

<div class="settings-section">
    <div class="settings-header">
        <h4 class="mb-0">
            <i class="bi bi-gear me-2"></i>
            System Settings
        </h4>
        <p class="mb-0 text-muted">Manage system configuration and appearance settings</p>
    </div>
    
    <div class="settings-body">
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="settings-grid">
            <!-- Logo Upload Section -->
            <div class="setting-card">
                <div class="setting-title">
                    <i class="bi bi-image setting-icon"></i>
                    Logo Management
                </div>
                
                <!-- Current Logo Preview -->
                <div class="logo-preview">
                    <?php if ($logo_exists): ?>
                        <img src="<?php echo getLogoUrl(); ?>" alt="Current Logo" class="img-fluid">
                    <?php else: ?>
                        <div class="text-muted">
                            <i class="bi bi-image" style="font-size: 2rem;"></i>
                            <div>No logo uploaded</div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Logo Information -->
                <?php if ($logo_exists): ?>
                    <div class="logo-info">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">File Size:</small>
                                <div class="fw-semibold"><?php echo number_format($logo_size / 1024, 1); ?> KB</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Last Modified:</small>
                                <div class="fw-semibold"><?php echo $logo_modified; ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Upload Form -->
                <form method="POST" enctype="multipart/form-data" id="logoUploadForm">
                    <div class="upload-area" id="uploadArea">
                        <div class="upload-icon">
                            <i class="bi bi-cloud-upload"></i>
                        </div>
                        <div class="upload-text">Click to upload or drag and drop</div>
                        <div class="upload-hint">PNG, JPG, GIF, WebP up to 2MB</div>
                        <input type="file" name="logo" id="logoFile" class="file-input" accept="image/*" required>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <button type="submit" name="upload_logo" class="btn btn-upload">
                            <i class="bi bi-upload me-2"></i>
                            Upload Logo
                        </button>
                        
                        <?php if ($logo_exists): ?>
                            <a href="<?php echo getLogoUrl(); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>
                                View Current
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- System Information -->
            <div class="setting-card">
                <div class="setting-title">
                    <i class="bi bi-info-circle setting-icon"></i>
                    System Information
                </div>
                
                <div class="row">
                    <div class="col-12 mb-3">
                        <small class="text-muted">Application Name:</small>
                        <div class="fw-semibold"><?php echo APP_NAME; ?></div>
                    </div>
                    <div class="col-12 mb-3">
                        <small class="text-muted">PHP Version:</small>
                        <div class="fw-semibold"><?php echo PHP_VERSION; ?></div>
                    </div>
                    <div class="col-12 mb-3">
                        <small class="text-muted">Server Time:</small>
                        <div class="fw-semibold"><?php echo date('Y-m-d H:i:s'); ?></div>
                    </div>
                    <div class="col-12">
                        <small class="text-muted">Upload Directory:</small>
                        <div class="fw-semibold"><?php echo realpath('../assets/images/'); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="setting-card">
                <div class="setting-title">
                    <i class="bi bi-lightning setting-icon"></i>
                    Quick Actions
                </div>
                
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="refreshLogo()">
                        <i class="bi bi-arrow-clockwise me-2"></i>
                        Refresh Logo Preview
                    </button>
                    <button class="btn btn-outline-info" onclick="clearForm()">
                        <i class="bi bi-x-circle me-2"></i>
                        Clear Form
                    </button>
                    <a href="../assets/images/" target="_blank" class="btn btn-outline-secondary">
                        <i class="bi bi-folder me-2"></i>
                        Open Images Folder
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// File upload handling
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('logoFile');
    const form = document.getElementById('logoUploadForm');
    
    // Click to upload
    uploadArea.addEventListener('click', function() {
        fileInput.click();
    });
    
    // File selection
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPEG, PNG, GIF, or WebP).');
                this.value = '';
                return;
            }
            
            // Validate file size (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('File size must be less than 2MB.');
                this.value = '';
                return;
            }
            
            // Update upload area text
            const uploadText = uploadArea.querySelector('.upload-text');
            uploadText.textContent = 'Selected: ' + file.name;
            uploadArea.style.borderColor = '#28a745';
            uploadArea.style.backgroundColor = '#e8f5e8';
        }
    });
    
    // Drag and drop
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });
    
    // Form submission
    form.addEventListener('submit', function(e) {
        if (!fileInput.files[0]) {
            e.preventDefault();
            alert('Please select a file to upload.');
            return;
        }
    });
});

// Refresh logo preview
function refreshLogo() {
    const logoPreview = document.querySelector('.logo-preview img');
    if (logoPreview) {
        const src = logoPreview.src.split('?')[0];
        logoPreview.src = src + '?v=' + new Date().getTime();
    }
    location.reload();
}

// Clear form
function clearForm() {
    document.getElementById('logoFile').value = '';
    const uploadArea = document.getElementById('uploadArea');
    const uploadText = uploadArea.querySelector('.upload-text');
    uploadText.textContent = 'Click to upload or drag and drop';
    uploadArea.style.borderColor = '#007bff';
    uploadArea.style.backgroundColor = '#f8f9ff';
}
</script>

<?php 
// Only render footer if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardFooter();
}
?>
