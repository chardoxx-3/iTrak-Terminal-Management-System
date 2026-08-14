<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Edit Driver</h4>
        <a href="<?= base_url('admin/manageDrivers') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to List
        </a>
    </div>

    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">Edit Driver Information</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/updateDriver/'.$driver['id']) ?>" method="post" enctype="multipart/form-data">
                <!-- Section 1: Personal Information -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3">Personal Information</h6>
                    </div>

<div class="col-md-12 mb-3">
    <label class="form-label">PROFILE IMAGE</label>
    <div class="d-flex align-items-start gap-3">
        <div class="profile-img-preview" style="width: 100px; height: 100px; background: #f0f2f9; border-radius: 12px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
            <?php if (!empty($driver['profile_image']) && file_exists(FCPATH . 'uploads/profile_images/' . $driver['profile_image'])): ?>
                <img id="imagePreview" src="<?= base_url('uploads/profile_images/' . $driver['profile_image']) ?>" style="max-width:100%; max-height:100%;">
            <?php else: ?>
                <img id="imagePreview" src="#" alt="Preview" style="max-width:100%; max-height:100%; display: none;">
                <i id="previewPlaceholder" class="fas fa-user-circle" style="font-size: 3rem; color: #7B84A3;"></i>
            <?php endif; ?>
        </div>
        <div class="flex-grow-1">
            <div class="d-flex gap-2 mb-2">
                <button type="button" class="btn btn-outline-primary" id="takePhotoBtn">
                    <i class="fas fa-camera"></i> Take Photo
                </button>
                <button type="button" class="btn btn-outline-secondary" id="uploadFileBtn">
                    <i class="fas fa-upload"></i> Upload from file
                </button>
            </div>
            <input type="file" name="profile_image" id="profileImage" class="form-control" accept="image/jpeg,image/png,image/webp" capture="environment" style="display: none;">
            <div class="form-check mt-2">
                <input type="checkbox" name="delete_profile_image" value="1" class="form-check-input" id="deleteProfileImg">
                <label class="form-check-label text-danger" for="deleteProfileImg">Delete current image</label>
            </div>
            <small class="text-muted">Max 2MB (JPG, PNG, WebP). Use camera or upload.</small>
        </div>
    </div>
</div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SURNAME <span class="text-danger">*</span></label>
                        <input type="text" name="surname" class="form-control" value="<?= old('surname', $driver['surname'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NAME <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= old('name', $driver['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">ADDRESS</label>
                        <textarea name="address" class="form-control" rows="2"><?= old('address', $driver['address'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Section 2: Vehicle/Unit Information -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3">Vehicle/Unit Information</h6>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">MAKE</label>
                        <input type="text" name="make" class="form-control" value="<?= old('make', $driver['make'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">MOTOR NO.</label>
                        <input type="text" name="motor_no" class="form-control" value="<?= old('motor_no', $driver['motor_no'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CHASSIS NO.</label>
                        <input type="text" name="chassis_no" class="form-control" value="<?= old('chassis_no', $driver['chassis_no'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">PLATE NUMBER</label>
                        <input type="text" name="plate_number" class="form-control" value="<?= old('plate_number', $driver['plate_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CASE NO.</label>
                        <input type="text" name="case_no" class="form-control" value="<?= old('case_no', $driver['case_no'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">COLOR</label>
                        <input type="text" name="color" class="form-control" value="<?= old('color', $driver['color'] ?? '') ?>">
                    </div>
<div class="col-md-6 mb-3">
    <label class="form-label">SERVICE LINE</label>
    <select name="service_line" class="form-select">
        <option value="">Select Service Line</option>
        <option value="R-1 POBLACION" <?= (old('service_line', $driver['service_line'] ?? '') == 'R-1 POBLACION') ? 'selected' : '' ?>>R-1 POBLACION</option>
        <option value="R-2 TUPSAN" <?= (old('service_line', $driver['service_line'] ?? '') == 'R-2 TUPSAN') ? 'selected' : '' ?>>R-2 TUPSAN</option>
        <option value="R-3 NAASAG" <?= (old('service_line', $driver['service_line'] ?? '') == 'R-3 NAASAG') ? 'selected' : '' ?>>R-3 NAASAG</option>
    </select>
</div>
<div class="col-md-6 mb-3">
    <label class="form-label">EXPIRES</label>
    <select name="expires" class="form-select">
        <option value="">Select Month</option>
        <?php
        $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        foreach ($months as $month):
        ?>
            <option value="<?= $month ?>" <?= (old('expires', $driver['expires'] ?? '') == $month) ? 'selected' : '' ?>><?= $month ?></option>
        <?php endforeach; ?>
    </select>
</div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">YEAR</label>
                        <input type="number" name="year" class="form-control" min="1900" max="<?= date('Y') + 5 ?>" value="<?= old('year', $driver['year'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">STATUS</label>
                        <select name="status" class="form-select">
                            <option value="ACTIVE" <?= ($driver['status'] ?? 'ACTIVE') == 'ACTIVE' ? 'selected' : '' ?>>ACTIVE</option>
                            <option value="INACTIVE" <?= ($driver['status'] ?? '') == 'INACTIVE' ? 'selected' : '' ?>>INACTIVE</option>
                            <option value="SOLD" <?= ($driver['status'] ?? '') == 'SOLD' ? 'selected' : '' ?>>SOLD</option>
                            <option value="CANCELLED" <?= ($driver['status'] ?? '') == 'CANCELLED' ? 'selected' : '' ?>>CANCELLED</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">MMOA NO.</label>
                        <input type="text" name="mmoa_no" class="form-control" value="<?= old('mmoa_no', $driver['mmoa_no'] ?? '') ?>">
                    </div>
                </div>

<!-- Section 3: Authorized Drivers (including primary) -->
<div class="row mb-4">
    <div class="col-12">
        <h6 class="border-bottom pb-2 mb-3">Authorized Drivers</h6>
        <p class="text-muted small">First row is the primary driver (owner/main driver). You can add more drivers below.</p>
    </div>
    <div class="col-12">
        <table class="table table-sm table-bordered" id="authDriversTable">
            <thead>
<tr>
    <th>Photo</th>
    <th>Driver Name <span class="text-danger">*</span></th>
    <th>Address</th>
    <th>License No.</th>
    <th>License Expiry</th>
    <th>RFID Tag ID</th>
    <th style="width: 100px">Actions</th>
</tr>
            </thead>
            <tbody id="authDriversBody">
                <!-- Dynamic rows will appear here -->
            </tbody>
        </table>
        <button type="button" class="btn btn-sm btn-outline-primary" id="addAuthDriverBtn">
            <i class="fas fa-plus"></i> Add Another Driver
        </button>
    </div>
</div>

                <!-- Section 4: Additional Information -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3">Additional Information</h6>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CONTACT NO. (NOT REQUIRED)</label>
                        <input type="text" name="contact_no" class="form-control" value="<?= old('contact_no', $driver['contact_no'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">ASSIGN TO (NOT REQUIRED)</label>
                        <input type="text" name="assign_to" class="form-control" value="<?= old('assign_to', $driver['assign_to'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">DATE (NOT REQUIRED)</label>
                        <input type="date" name="record_date" class="form-control" value="<?= old('record_date', isset($driver['record_date']) && $driver['record_date'] ? date('Y-m-d', strtotime($driver['record_date'])) : '') ?>">
                    </div>
                </div>
                
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary px-4">Update Driver</button>
                    <a href="<?= base_url('admin/manageDrivers') ?>" class="btn btn-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Camera Modal -->
<div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Take Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <video id="video" width="100%" autoplay playsinline style="border-radius: 8px; max-height: 400px;"></video>
                <canvas id="canvas" style="display: none;"></canvas>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="captureBtn">Capture</button>
            </div>
        </div>
    </div>
</div>

<!-- Photo Source Selection Modal -->
<div class="modal fade" id="photoSourceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Driver Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-grid gap-3">
                    <button type="button" class="btn btn-outline-primary btn-lg py-3" id="photoSourceCamera">
                        <i class="fas fa-camera fa-2x d-block mb-2"></i>
                        Take Photo
                        <small class="d-block text-muted">Use camera to take a new photo</small>
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-lg py-3" id="photoSourceUpload">
                        <i class="fas fa-upload fa-2x d-block mb-2"></i>
                        Upload from File
                        <small class="d-block text-muted">Choose existing photo from device</small>
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script>
// All authorized drivers (primary driver is included with is_primary=1)
const allDrivers = <?= json_encode($authorized_drivers ?? []) ?>;

const otherDrivers = <?= json_encode($authorized_drivers ?? []) ?>;

// Make triggerAuthPhoto globally accessible
window.triggerAuthPhoto = function(thumbEl) {
    const row = thumbEl.closest('tr');
    const fileInput = row.querySelector('.auth-photo-input');
    
    // Store references for later use
    window._currentAuthFileInput = fileInput;
    window._currentAuthThumbEl = thumbEl;
    
    // Show the photo source modal
    const photoSourceModal = new bootstrap.Modal(document.getElementById('photoSourceModal'));
    photoSourceModal.show();
};

// Auto crop + resize helper for authorized driver
function autoCropAndReplaceAuth(file, fileInput, thumbEl) {
    const img = new Image();
    const url = URL.createObjectURL(file);
    img.onload = function() {
        URL.revokeObjectURL(url);
        const size = Math.min(img.width, img.height);
        const sx = (img.width - size) / 2;
        const sy = (img.height - size) / 2;
        const canvas = document.createElement('canvas');
        canvas.width = 300; canvas.height = 300;
        canvas.getContext('2d').drawImage(img, sx, sy, size, size, 0, 0, 300, 300);
        canvas.toBlob(blob => {
            if (!blob) return;
            const cropped = new File([blob], 'auth_driver_photo.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(cropped);
            fileInput.files = dt.files;
            // Update thumb preview
            const reader = new FileReader();
            reader.onload = e => {
                thumbEl.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,0.45);text-align:center;padding:2px 0;">
                        <i class="fas fa-camera" style="font-size:0.65rem;color:#fff;"></i>
                    </div>`;
            };
            reader.readAsDataURL(cropped);
        }, 'image/jpeg', 0.9);
    };
    img.src = url;
}

// Camera capture for authorized driver
let _authCameraTarget = null;

function startAuthCamera(fileInput, thumbEl) {
    _authCameraTarget = { fileInput, thumbEl };
    const video = document.getElementById('video');
    const cameraModal = new bootstrap.Modal(document.getElementById('cameraModal'));
    
    if (window._authStream) {
        window._authStream.getTracks().forEach(t => t.stop());
    }
    
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
        .then(s => {
            window._authStream = s;
            video.srcObject = s;
            video.play();

            // Signal that capture is for auth driver, NOT personal photo
            window._captureForAuth = true;

            cameraModal.show();

            const captureBtn = document.getElementById('captureBtn');
            captureBtn.onclick = function() {
                const canvas = document.getElementById('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);
                canvas.toBlob(blob => {
                    if (!blob) return;
                    const file = new File([blob], 'auth_camera_photo.jpg', { type: 'image/jpeg' });
                    cameraModal.hide();
                    s.getTracks().forEach(t => t.stop());
                    window._captureForAuth = false;
                    captureBtn.onclick = null;
                    if (_authCameraTarget) {
                        autoCropAndReplaceAuth(file, _authCameraTarget.fileInput, _authCameraTarget.thumbEl);
                        _authCameraTarget = null;
                    }
                }, 'image/jpeg', 0.95);
            };

            const modalEl = document.getElementById('cameraModal');
            const restoreHandler = function() {
                window._captureForAuth = false;
                captureBtn.onclick = null;
                modalEl.removeEventListener('hidden.bs.modal', restoreHandler);
            };
            modalEl.addEventListener('hidden.bs.modal', restoreHandler);
        })
        .catch(err => alert('Camera error: ' + err.message));
}

document.addEventListener('DOMContentLoaded', function() {
    const tbody = document.getElementById('authDriversBody');
    let driverIndex = 0;

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    function addDriverRow(driverData = null, existingId = null) {
        const idx = driverIndex++;
        const row = document.createElement('tr');
        const existingPhoto = driverData?.profile_image ?? null;
        const photoPreviewSrc = existingPhoto
            ? `<?= base_url('uploads/profile_images/') ?>${existingPhoto}`
            : null;

row.innerHTML = `
            ${existingId !== null ? `<input type="hidden" name="drivers_list[${idx}][id]" value="${existingId}">` : ''}
            <td style="width:90px; vertical-align:middle;">
                <div style="position:relative; width:64px; height:64px; background:#f0f2f9; border-radius:10px; overflow:hidden; display:flex; align-items:center; justify-content:center; cursor:pointer;" 
                     title="Click to add photo" onclick="triggerAuthPhoto(this)">
                    ${photoPreviewSrc
                        ? `<img src="${photoPreviewSrc}" style="width:100%;height:100%;object-fit:cover;">`
                        : `<i class='fas fa-user-circle' style='font-size:2rem;color:#7B84A3;'></i>`
                    }
                    <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,0.45);text-align:center;padding:2px 0;">
                        <i class="fas fa-camera" style="font-size:0.65rem;color:#fff;"></i>
                    </div>
                </div>
                <input type="file" name="drivers_list[${idx}][profile_image]" 
                       class="auth-photo-input" accept="image/jpeg,image/png,image/webp" style="display:none;">
            </td>
            <td>
                <input type="text" name="drivers_list[${idx}][driver_name]"
                       class="form-control form-control-sm"
                       value="${escapeHtml(driverData?.driver_name || '')}"
                       placeholder="Full name" required>
            </td>
            <td>
                <input type="text" name="drivers_list[${idx}][driver_address]"
                       class="form-control form-control-sm"
                       value="${escapeHtml(driverData?.driver_address || '')}"
                       placeholder="Address">
            </td>
            <td>
                <input type="text" name="drivers_list[${idx}][license_no]"
                       class="form-control form-control-sm"
                       value="${escapeHtml(driverData?.license_no || '')}"
                       placeholder="License #">
            </td>
            <td>
                <input type="date" name="drivers_list[${idx}][license_expiry]"
                       class="form-control form-control-sm"
                       value="${escapeHtml(driverData?.license_expiry || '')}">
            </td>
            <td>
                <input type="text" name="drivers_list[${idx}][rfid_tag]"
                       class="form-control form-control-sm"
                       value="${escapeHtml(driverData?.rfid_tag || '')}"
                       placeholder="Scan RFID">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-row">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;

        // Wire up file input → preview
        const fileInput = row.querySelector('.auth-photo-input');
        const thumbDiv = row.querySelector('div[onclick]');
        
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;
            autoCropAndReplaceAuth(file, fileInput, thumbDiv);
        });

        row.querySelector('.remove-row').addEventListener('click', () => row.remove());
        tbody.appendChild(row);
    }

    // Load all drivers
    allDrivers.forEach(drv => {
        addDriverRow(drv, drv.id || null);
    });

    document.getElementById('addAuthDriverBtn').addEventListener('click', () => addDriverRow());
});

// Setup Photo Source Modal handlers
document.addEventListener('DOMContentLoaded', function() {
    // Camera option
    const cameraOption = document.getElementById('photoSourceCamera');
    const uploadOption = document.getElementById('photoSourceUpload');
    const photoSourceModal = document.getElementById('photoSourceModal');
    
    if (cameraOption) {
        cameraOption.addEventListener('click', function() {
            // Close the source modal
            const modal = bootstrap.Modal.getInstance(photoSourceModal);
            modal.hide();
            
            // Give time for modal to close, then open camera
            setTimeout(() => {
                if (window._currentAuthFileInput && window._currentAuthThumbEl) {
                    startAuthCamera(window._currentAuthFileInput, window._currentAuthThumbEl);
                }
            }, 300);
        });
    }
    
    if (uploadOption) {
        uploadOption.addEventListener('click', function() {
            // Close the source modal
            const modal = bootstrap.Modal.getInstance(photoSourceModal);
            modal.hide();
            
            // Trigger file upload
            setTimeout(() => {
                if (window._currentAuthFileInput) {
                    window._currentAuthFileInput.click();
                }
            }, 300);
        });
    }
    
    // Clean up when modal is closed
    if (photoSourceModal) {
        photoSourceModal.addEventListener('hidden.bs.modal', function() {
            window._currentAuthFileInput = null;
            window._currentAuthThumbEl = null;
        });
    }
});


document.addEventListener('DOMContentLoaded', function() {
    // DOM elements
    const takePhotoBtn = document.getElementById('takePhotoBtn');
    const uploadFileBtn = document.getElementById('uploadFileBtn');
    const fileInput = document.getElementById('profileImage');
    const previewImg = document.getElementById('imagePreview');
    const placeholder = document.getElementById('previewPlaceholder');
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('captureBtn');
    const cameraModalEl = document.getElementById('cameraModal');
    const cameraModal = new bootstrap.Modal(cameraModalEl);
    
    let currentStream = null;

    // Clean up video element and stream
    function stopCamera() {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
            currentStream = null;
        }
        if (video.srcObject) {
            video.srcObject.getTracks().forEach(track => track.stop());
            video.srcObject = null;
        }
        video.pause();
        video.srcObject = null;
    }

    // Show file picker
    if (uploadFileBtn) {
        uploadFileBtn.addEventListener('click', () => fileInput.click());
    }

    // Open camera modal
    if (takePhotoBtn) {
        takePhotoBtn.addEventListener('click', async () => {
            try {
                // Clean up any existing camera
                stopCamera();
                
                // Request rear camera (environment)
                const stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: 'environment' } 
                });
                currentStream = stream;
                
                // Attach stream to video element
                video.srcObject = stream;
                
                // Play with proper promise handling
                await video.play().catch(err => {
                    console.warn('Play interrupted, but camera may still work:', err);
                });
                
                cameraModal.show();
            } catch (err) {
                alert('Could not access camera: ' + err.message);
            }
        });
    }
    
// Capture photo — only handles personal photo (auth driver capture uses .onclick override)
    if (captureBtn) {
        captureBtn.addEventListener('click', () => {
            // Skip if camera was opened by an authorized driver row
            if (window._captureForAuth) return;

            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            canvas.toBlob(blob => {
                if (!blob) return;
                const file = new File([blob], 'camera_photo.jpg', { type: 'image/jpeg' });
                processAndReplace(file); // crop + resize + inject into fileInput.files
                cameraModal.hide();
                stopCamera();
            }, 'image/jpeg', 0.9);
        });
    }
    
    // Stop camera when modal closes
    if (cameraModalEl) {
        cameraModalEl.addEventListener('hidden.bs.modal', () => {
            stopCamera();
        });
    }
    
    // Existing file input change handler
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    previewImg.src = ev.target.result;
                    previewImg.style.display = 'block';
                    if (placeholder) placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            } else if (!file) {
                previewImg.style.display = 'none';
                if (placeholder) placeholder.style.display = 'flex';
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('profileImage');
    const previewImg = document.getElementById('imagePreview');
    const previewPlaceholder = document.getElementById('previewPlaceholder');
    const takePhotoBtn = document.getElementById('takePhotoBtn');
    const uploadFileBtn = document.getElementById('uploadFileBtn');

    // Helper: auto center crop to square and resize to 300x300
    function autoCropAndResize(file, callback) {
        const img = new Image();
        const url = URL.createObjectURL(file);
        img.onload = function() {
            URL.revokeObjectURL(url);
            const size = Math.min(img.width, img.height);
            const sx = (img.width - size) / 2;
            const sy = (img.height - size) / 2;
            
            const canvas = document.createElement('canvas');
            canvas.width = 300;
            canvas.height = 300;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, sx, sy, size, size, 0, 0, 300, 300);
            
            canvas.toBlob(blob => {
                if (!blob) return callback(null);
                const croppedFile = new File([blob], 'profile_thumb.jpg', { type: 'image/jpeg' });
                callback(croppedFile);
            }, 'image/jpeg', 0.9);
        };
        img.src = url;
    }

    // Update preview after cropping
    function updatePreview(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';
            if (previewPlaceholder) previewPlaceholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    // Replace file input with cropped version
    function processAndReplace(file) {
        if (!file || !file.type.startsWith('image/')) return;
        autoCropAndResize(file, function(croppedFile) {
            if (croppedFile) {
                const dt = new DataTransfer();
                dt.items.add(croppedFile);
                fileInput.files = dt.files;
                updatePreview(croppedFile);
            } else {
                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;
                updatePreview(file);
            }
        });
    }

    // --- File upload ---
    if (uploadFileBtn) {
        uploadFileBtn.addEventListener('click', () => fileInput.click());
    }
    
if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) processAndReplacePersonal(file);
        });
    }

    // --- Camera capture ---
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const cameraModal = new bootstrap.Modal(document.getElementById('cameraModal'));
    let stream = null;

    async function startCamera() {
        if (stream) stopCamera();
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
            video.srcObject = stream;
            await video.play();
            cameraModal.show();
        } catch (err) {
            alert('Camera error: ' + err.message);
        }
    }

    function stopCamera() {
        if (stream) {
            stream.getTracks().forEach(t => t.stop());
            stream = null;
        }
        video.srcObject = null;
    }

    if (takePhotoBtn) {
        takePhotoBtn.addEventListener('click', startCamera);
    }

// In the personal photo DOMContentLoaded block, replace the captureBtn listener:
    const captureBtn = document.getElementById('captureBtn');
    if (captureBtn) {
        captureBtn.addEventListener('click', () => {
            // If an authorized driver camera session is active, let startAuthCamera's onclick handle it
            if (window._captureForAuth) return;

            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            canvas.toBlob(blob => {
                if (!blob) return;
                const file = new File([blob], 'camera_photo.jpg', { type: 'image/jpeg' });
                cameraModal.hide();
                stopCamera();
                processAndReplace(file);
            }, 'image/jpeg', 0.95);
        });
    }

    if (document.getElementById('cameraModal')) {
        document.getElementById('cameraModal').addEventListener('hidden.bs.modal', stopCamera);
    }
});

// Shared crop+resize+inject helper for personal photo (used by both upload and camera)
function autoCropAndResizePersonal(file, callback) {
    const img = new Image();
    const url = URL.createObjectURL(file);
    img.onload = function() {
        URL.revokeObjectURL(url);
        const size = Math.min(img.width, img.height);
        const sx = (img.width - size) / 2;
        const sy = (img.height - size) / 2;
        const canvas = document.createElement('canvas');
        canvas.width = 300; canvas.height = 300;
        canvas.getContext('2d').drawImage(img, sx, sy, size, size, 0, 0, 300, 300);
        canvas.toBlob(blob => {
            if (!blob) return callback(null);
            callback(new File([blob], 'profile_thumb.jpg', { type: 'image/jpeg' }));
        }, 'image/jpeg', 0.9);
    };
    img.src = url;
}

function processAndReplacePersonal(file) {
    if (!file || !file.type.startsWith('image/')) return;
    const fileInput = document.getElementById('profileImage');
    const previewImg = document.getElementById('imagePreview');
    const previewPlaceholder = document.getElementById('previewPlaceholder');
    autoCropAndResizePersonal(file, function(croppedFile) {
        const f = croppedFile || file;
        const dt = new DataTransfer();
        dt.items.add(f);
        fileInput.files = dt.files;
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';
            if (previewPlaceholder) previewPlaceholder.style.display = 'none';
        };
        reader.readAsDataURL(f);
    });
}

</script>

<style>
#video {
    min-height: 200px;
    background: #000;
}
</style>

<?= $this->include('layouts/footer') ?>